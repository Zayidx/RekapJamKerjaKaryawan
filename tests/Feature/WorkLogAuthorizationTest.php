<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkLogAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_operator_cannot_edit_another_operator_report(): void
    {
        $first = $this->operatorUser('Operator A');
        $second = $this->operatorUser('Operator B');
        $workLog = $this->workLog($second->operator);

        $this->actingAs($first)->get(route('operator.reports.edit', $workLog))->assertForbidden();
    }

    public function test_operator_can_edit_own_report(): void
    {
        $user = $this->operatorUser('Operator A');
        $workLog = $this->workLog($user->operator);

        $this->actingAs($user)->get(route('operator.reports.edit', $workLog))->assertOk();
    }

    public function test_admin_can_edit_any_report(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $operator = $this->operatorUser('Operator A');
        $workLog = $this->workLog($operator->operator);

        $this->actingAs($admin)->get(route('admin.reports.edit', $workLog))->assertOk();
    }

    public function test_operator_customer_project_is_stored_in_uppercase_and_required(): void
    {
        $user = $this->operatorUser('Operator A');
        $equipment = Equipment::factory()->create();
        $data = [
            'operator_id' => $user->operator->id,
            'equipment_id' => $equipment->id,
            'work_date' => today()->toDateString(),
            'work_hours' => 8,
        ];

        $this->actingAs($user)->post(route('operator.reports.store'), $data)
            ->assertSessionHasErrors('customer_project');

        $this->post(route('operator.reports.store'), $data + ['customer_project' => '  samwan kiic  '])
            ->assertRedirect(route('operator.history'));

        $this->assertDatabaseHas('work_logs', ['customer_project' => 'SAMWAN KIIC']);
    }

    private function operatorUser(string $name): User
    {
        $user = User::factory()->create(['name' => $name, 'role' => 'operator']);
        $user->operator()->create([
            'name' => $name,
            'nip' => 'NIP-'.$user->id,
            'is_active' => true,
        ]);

        return $user->fresh('operator');
    }

    private function workLog(Operator $operator): WorkLog
    {
        $equipment = Equipment::factory()->create();

        return WorkLog::factory()->create([
            'equipment_id' => $equipment->id,
            'operator_id' => $operator->id,
            'created_by' => $operator->user_id,
        ]);
    }
}
