<?php

namespace Database\Factories;

use App\Models\CaseModel;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Report>
 */
class ReportFactory extends Factory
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
            'title' => $this->faker->sentence(4),
            'report_type' => $this->faker->randomElement(['investigasi', 'pengawasan', 'penutup', 'statistik']),
            'report_content' => $this->faker->paragraphs(3, true),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected', 'need_info']),
            'is_confidential' => $this->faker->boolean(20),
            'is_anonymous' => $this->faker->boolean(10),
            'reporter_id' => User::factory(),
            'location_id' => Location::factory(),
            'incident_datetime' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
            'submitted_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'attachment' => null,
            'admin_notes' => null,
            'requested_info' => null,
            'report_number' => 'LAP-KALBAR-' . $this->faker->unique()->numerify('########'),
        ];
    }
}
