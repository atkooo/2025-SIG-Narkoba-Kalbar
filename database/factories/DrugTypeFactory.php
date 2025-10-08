<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DrugType>
 */
class DrugTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'drug_name' => $this->faker->randomElement(['Ganja', 'Sabu', 'Ekstasi', 'Heroin', 'Kokain', 'Marijuana']),
            'category' => $this->faker->randomElement(['Narkotika', 'Psikotropika', 'Bahan Adiktif']),
            'description' => $this->faker->optional()->sentence(),
        ];
    }
}
