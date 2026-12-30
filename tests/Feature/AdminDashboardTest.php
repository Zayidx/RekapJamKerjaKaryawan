<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use App\Models\WorkLog;
use App\Models\WorkLogAudit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_reports_by_equipment_and_reset_empty_results(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $first = WorkLog::factory()->create(['work_hours' => 7]);
        $second = WorkLog::factory()->create(['work_hours' => 5]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('12 jam')
            ->assertSee(route('admin.reports.edit', $first))
            ->assertSee(route('admin.reports.edit', $second));

        $this->get(route('admin.dashboard', ['equipment_id' => $first->equipment_id]))
            ->assertOk()
            ->assertSeeText('7 jam')
            ->assertDontSee(route('admin.reports.edit', $second).'"', false);

        $this->get(route('admin.dashboard', ['date_to' => '2000-01-01']))
            ->assertOk()
            ->assertSeeText('Tidak ada laporan')
            ->assertSeeText('Reset');
    }

    public function test_insights_follow_active_filters_and_show_empty_state(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $first = WorkLog::factory()->create(['work_hours' => 8, 'customer_project' => 'PROJECT A']);
        WorkLog::factory()->create(['work_hours' => 4, 'customer_project' => 'PROJECT B']);

        $this->actingAs($admin)->get(route('admin.dashboard', ['equipment_id' => $first->equipment_id]))
            ->assertOk()
            ->assertSeeText('Operator paling rajin')
            ->assertSeeText('Customer project teratas')
            ->assertSeeText('PROJECT A')
            ->assertDontSeeText('PROJECT B');

        $this->get(route('admin.dashboard', ['date_to' => '2000-01-01']))
            ->assertOk()
            ->assertSeeText('Belum ada data pada filter ini.');
    }

    public function test_admin_can_create_report_and_keep_selected_equipment_after_sorting(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $operator = Operator::factory()->create();
        $equipment = Equipment::factory()->create();

        $this->actingAs($admin)->get(route('admin.reports.create'))->assertOk();
        $this->post(route('admin.reports.store'), [
            'operator_id' => $operator->id,
            'equipment_id' => $equipment->id,
            'customer_project' => 'project utama',
            'work_date' => today()->toDateString(),
            'work_hours' => 8,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('work_logs', ['customer_project' => 'PROJECT UTAMA', 'created_by' => $admin->id]);
        $report = WorkLog::query()->firstOrFail();
        $this->assertSame(1, substr_count($this->get(route('admin.reports.edit', $report))->getContent(), 'name="customer_project"'));
        $this->get(route('admin.dashboard', ['equipment_tab' => $equipment->id, 'sort' => 'work_hours']))
            ->assertOk()
            ->assertSee('name="equipment_tab" id="equipment-tab-filter" value="'.$equipment->id.'"', false)
            ->assertSee('value="equipment-'.$equipment->id.'" selected', false);
    }

    public function test_only_admin_can_delete_report_and_its_audit(): void
    {
        $report = WorkLog::factory()->create();
        $audit = WorkLogAudit::create([
            'work_log_id' => $report->id,
            'user_id' => $report->created_by,
            'field' => 'work_hours',
            'old_value' => '7',
            'new_value' => '8',
            'changed_at' => now(),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'operator']))
            ->delete(route('admin.reports.destroy', $report))->assertForbidden();
        $this->assertDatabaseHas('work_logs', ['id' => $report->id]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->delete(route('admin.reports.destroy', $report))->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('work_logs', ['id' => $report->id]);
        $this->assertDatabaseMissing('work_log_audits', ['id' => $audit->id]);
    }

    public function test_deleting_report_keeps_dashboard_filters_and_selected_equipment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $report = WorkLog::factory()->create();
        $other = WorkLog::factory()->create(['equipment_id' => $report->equipment_id]);
        $filters = ['sort' => 'work_hours', 'direction' => 'asc', 'equipment_tab' => $report->equipment_id];

        $this->actingAs($admin)->delete(route('admin.reports.destroy', ['workLog' => $report] + $filters))
            ->assertRedirect(route('admin.dashboard', $filters));

        $this->get(route('admin.dashboard', $filters))
            ->assertOk()
            ->assertSee('value="equipment-'.$other->equipment_id.'" selected', false)
            ->assertSee(route('admin.reports.edit', ['workLog' => $other] + $filters));
    }

    public function test_deleting_last_report_keeps_empty_selected_equipment_visible(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $report = WorkLog::factory()->create();
        WorkLog::factory()->create();
        $filters = ['equipment_tab' => $report->equipment_id];

        $this->actingAs($admin)->delete(route('admin.reports.destroy', ['workLog' => $report] + $filters))
            ->assertRedirect(route('admin.dashboard', $filters));
        $this->get(route('admin.dashboard', $filters))
            ->assertOk()
            ->assertSee('value="equipment-'.$report->equipment_id.'" selected', false)
            ->assertSeeText('Tidak ada rekap untuk alat ini');
    }

    public function test_editing_report_keeps_dashboard_filters_and_selected_equipment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $report = WorkLog::factory()->create();
        $filters = ['sort' => 'work_hours', 'direction' => 'asc', 'equipment_tab' => $report->equipment_id];

        $this->actingAs($admin)->get(route('admin.reports.edit', ['workLog' => $report] + $filters))
            ->assertOk()
            ->assertSee(route('admin.reports.update', ['workLog' => $report] + $filters));

        $this->put(route('admin.reports.update', ['workLog' => $report] + $filters), [
            'operator_id' => $report->operator_id,
            'equipment_id' => $report->equipment_id,
            'customer_project' => 'project revisi',
            'work_date' => $report->work_date->toDateString(),
            'work_hours' => $report->work_hours,
        ])->assertRedirect(route('admin.dashboard', $filters));

        $this->get(route('admin.dashboard', $filters))
            ->assertSee('value="equipment-'.$report->equipment_id.'" selected', false);
    }
}
