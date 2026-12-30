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
        $this->assertDatabaseCount('work_logs', 449);

        $this->seed(RealData::class);

        $this->assertDatabaseCount('work_logs', 449);
        $this->assertSame(3797, WorkLog::sum('work_hours'));
        $this->assertSame(194, WorkLog::where('customer_project', 'SAMWAN-KIICJKT13')->count());
        $this->assertSame(0, WorkLog::where('customer_project', 'BELUM DIISI')->count());
        $this->assertSame(2, WorkLog::query()
            ->whereRelation('operator', 'name', 'RIKI')
            ->whereRelation('equipment', 'code', 'A-21')
            ->where('work_date', '2026-12-04')
            ->where('work_hours', 5)
            ->count());
    }
}
