<?php

namespace Database\Seeders;

use App\Models\CustomerProject;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Rekap',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $operatorUser = User::factory()->create([
            'name' => 'Operator Demo',
            'email' => 'operator@example.com',
            'password' => 'password',
            'role' => 'operator',
        ]);
        $operator = Operator::create([
            'user_id' => $operatorUser->id,
            'name' => 'Operator Demo',
            'nip' => 'OP-001',
            'contact' => '08123456789',
            'is_active' => true,
        ]);
        $equipment = Equipment::factory()->create([
            'code' => 'EX-001',
            'name' => 'Excavator Demo',
            'is_active' => true,
        ]);
        $customerProject = CustomerProject::factory()->create([
            'customer_name' => 'Customer Demo',
            'project_name' => 'Project Demo',
            'is_active' => true,
        ]);
        WorkLog::factory()->create([
            'equipment_id' => $equipment->id,
            'operator_id' => $operator->id,
            'created_by' => $operatorUser->id,
            'customer_project_id' => $customerProject->id,
            'work_date' => now()->toDateString(),
            'work_hours' => 7,
        ]);
        User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }
}
