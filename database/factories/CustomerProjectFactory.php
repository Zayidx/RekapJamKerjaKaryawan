<?php

namespace Database\Factories;

use App\Models\CustomerProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CustomerProject> */
class CustomerProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_name' => fake()->company(),
            'project_name' => fake()->words(2, true),
            'is_active' => true,
            'notes' => null,
        ];
    }
}
