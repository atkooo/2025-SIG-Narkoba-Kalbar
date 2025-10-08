<?php

namespace Database\Factories;

use App\Models\CaseModel;
use App\Models\DrugType;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Evidence>
 */
class EvidenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_id' => CaseModel::factory(),
            'drug_type_id' => DrugType::factory(),
            'quantity' => $this->faker->randomFloat(2, 0.1, 1000),
            'description' => $this->faker->sentence(8),
            'location_id' => Location::factory(),
            'storage_location' => $this->faker->optional()->sentence(),
            'collected_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'collected_by' => User::factory(),
            'status' => $this->faker->randomElement(['active', 'disposed', 'destroyed']),
            'notes' => $this->faker->optional()->sentence(),
            'photos' => null,
        ];
    }
}
