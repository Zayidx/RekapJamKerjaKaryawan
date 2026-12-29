<?php

namespace Database\Factories;

use App\Models\CustomerProject;
use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WorkLog> */
class WorkLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'equipment_id' => Equipment::factory(),
            'operator_id' => Operator::factory(),
            'customer_project_id' => CustomerProject::factory(),
            'work_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'work_hours' => fake()->numberBetween(1, 12),
            'created_by' => User::factory(),
            'edited_by' => null,
        ];
    }
}
