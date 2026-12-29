<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Equipment> */
class EquipmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('EQ-###'),
            'name' => fake()->word(),
            'is_active' => true,
            'notes' => null,
        ];
    }
}
