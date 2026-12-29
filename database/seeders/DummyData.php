<?php

namespace Database\Seeders;

use App\Models\CustomerProject;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\WorkLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DummyData extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $equipmentIds = Equipment::query()->where('is_active', true)->pluck('id');
        $customerProjectIds = CustomerProject::query()->where('is_active', true)->pluck('id');
        $operators = Operator::query()->with('user')->where('is_active', true)->get();

        if ($equipmentIds->isEmpty() || $customerProjectIds->isEmpty() || $operators->isEmpty()) {
            $this->command?->warn('DummyData membutuhkan alat, customer/project, dan operator aktif. Jalankan DatabaseSeeder terlebih dahulu.');

            return;
        }

        foreach ($operators as $operator) {
            if (! $operator->user) {
                continue;
            }

            for ($index = 0; $index < 4; $index++) {
                WorkLog::create([
                    'equipment_id' => $equipmentIds->random(),
                    'operator_id' => $operator->id,
                    'customer_project_id' => $customerProjectIds->random(),
                    'work_date' => Carbon::today()->subDays(($index * 3) + ($operator->id % 7)),
                    'work_hours' => fake()->numberBetween(5, 12),
                    'created_by' => $operator->user_id,
                    'edited_by' => null,
                ]);
            }
        }
    }
}
