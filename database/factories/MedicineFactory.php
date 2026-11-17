<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word() . ' ' . fake()->numberBetween(100, 1000) . 'mg',
            'generic_name' => fake()->word(),
            'dosage' => fake()->numberBetween(100, 1000) . 'mg',
            'form' => fake()->randomElement(['comprimé', 'sirop', 'gélule', 'injection']),
            'description' => fake()->sentence(),
            'requires_prescription' => false,
        ];
    }
}
