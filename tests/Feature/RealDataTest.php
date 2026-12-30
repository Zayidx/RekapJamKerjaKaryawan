<?php

namespace Tests\Feature;

use App\Models\WorkLog;
use Database\Seeders\RealData;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RealDataTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_default_seed_preserves_all_december_entries_without_duplicating_them_on_rerun(): void
    {
        $this->seed();
        $this->assertDatabaseCount('work_logs', 448);

        $this->seed(RealData::class);

        $this->assertDatabaseCount('work_logs', 448);
        $this->assertSame(3803, WorkLog::sum('work_hours'));
        $this->assertSame(196, WorkLog::where('customer_project', 'SAMWAN-KIICJKT13')->count());
        $this->assertSame(0, WorkLog::where('customer_project', 'BELUM DIISI')->count());
        $this->assertSame(2, WorkLog::query()
            ->whereRelation('operator', 'name', 'RIKI')
            ->whereRelation('equipment', 'code', 'A-21')
            ->where('work_date', '2026-12-04')
            ->where('work_hours', 5)
            ->count());

        $expected = collect(json_decode(file_get_contents(database_path('seeders/jam_kerja_desember_2026_customer_project.json')), true, flags: JSON_THROW_ON_ERROR))
            ->sortBy(fn ($row) => json_encode($row))->values()->all();
        $actual = WorkLog::with(['equipment', 'operator'])->get()->map(fn (WorkLog $log): array => [
            'equipment_code' => str_replace('-', '', $log->equipment->code),
            'operator_name' => $log->operator->name,
            'work_date' => $log->work_date->toDateString(),
            'work_hours' => $log->work_hours,
            'customer_project' => $log->customer_project,
        ])->sortBy(fn ($row) => json_encode($row))->values()->all();
        $this->assertSame($expected, $actual);
    }
}
