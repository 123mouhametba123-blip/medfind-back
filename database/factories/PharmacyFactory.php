<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PharmacyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'pharmacy']),
            'name' => 'Pharmacie ' . fake()->lastName(),
            'address' => fake()->streetAddress(),
            'neighborhood' => fake()->randomElement(['Plateau', 'Médina', 'Point E', 'Parcelles Assainies']),
            'city' => 'Dakar',
            'phone' => '77' . fake()->numerify('#######'),
            'is_approved' => false,
        ];
    }
}
