<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CaseModel>
 */
class CaseModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => $this->faker->sentence(10),
            'status' => $this->faker->randomElement(['dilaporkan', 'investigasi', 'ditutup']),
            'incident_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'reported_by' => User::factory(),
            'handled_by' => User::factory(),
            'source' => $this->faker->randomElement(['laporan', 'internal']),
            'unit' => 'Bid Berantas',
            'location_id' => Location::factory(),
        ];
    }
}
