<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DrugTypeFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            'drug_name' => $this->faker->randomElement(['Ganja', 'Sabu', 'Ekstasi', 'Heroin', 'Kokain', 'Marijuana']),
            'category' => $this->faker->randomElement(['Narkotika', 'Psikotropika', 'Bahan Adiktif']),
            'description' => $this->faker->optional()->sentence(),
        ];
    }
}
