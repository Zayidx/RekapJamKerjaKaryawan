<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Operator;
use App\Models\WorkLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RealData extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(__DIR__.'/jam_kerja_desember_2026_customer_project.json'), true, flags: JSON_THROW_ON_ERROR);
        $equipment = Equipment::all()->groupBy(fn (Equipment $unit): string => str_replace('-', '', $unit->code));
        $operators = Operator::all()->groupBy('name');

        DB::transaction(function () use ($rows, $equipment, $operators): void {
            $existing = WorkLog::query()
                ->whereBetween('work_date', ['2026-12-01', '2026-12-31'])
                ->get()
                ->countBy(fn (WorkLog $log): string => $log->equipment_id.'|'.$log->operator_id.'|'.$log->work_date->toDateString().'|'.$log->work_hours);

            $pending = [];
            $now = now();

            foreach ($rows as $row) {
                $unit = $equipment->get($row['equipment_code'])?->sole();
                $operator = $operators->get($row['operator_name'])?->sole();

                if (! $unit || ! $operator?->user_id) {
                    throw new RuntimeException("Periksa alat {$row['equipment_code']} dan akun operator {$row['operator_name']}.");
                }

                $key = implode('|', [$unit->id, $operator->id, $row['work_date'], $row['work_hours']]);
                if ($existing->get($key, 0) > 0) {
                    $existing->put($key, $existing->get($key) - 1);

                    if (isset($row['customer_project'])) {
                        WorkLog::query()->where('equipment_id', $unit->id)
                            ->where('operator_id', $operator->id)
                            ->whereDate('work_date', $row['work_date'])
                            ->where('work_hours', $row['work_hours'])
                            ->where('customer_project', 'BELUM DIISI')
                            ->first()?->update(['customer_project' => mb_strtoupper($row['customer_project'])]);
                    }

                    continue;
                }

                $pending[] = [
                    'equipment_id' => $unit->id,
                    'operator_id' => $operator->id,
                    'customer_project' => mb_strtoupper($row['customer_project'] ?? 'BELUM DIISI'),
                    'work_date' => $row['work_date'],
                    'work_hours' => $row['work_hours'],
                    'created_by' => $operator->user_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($pending, 100) as $batch) {
                WorkLog::query()->insert($batch);
            }
        });
    }
}
