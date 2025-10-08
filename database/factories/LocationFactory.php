<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $regencies = [
            'KABUPATEN SAMBAS',
            'KABUPATEN BENGKAYANG',
            'KABUPATEN LANDAK',
            'KABUPATEN MEMPAWAH',
            'KABUPATEN SANGGAU',
            'KABUPATEN KETAPANG',
            'KABUPATEN SINTANG',
            'KABUPATEN KAPUAS HULU',
            'KABUPATEN SEKADAU',
            'KABUPATEN MELAWI',
            'KABUPATEN KAYONG UTARA',
            'KABUPATEN KUBU RAYA',
            'KOTA PONTIANAK',
            'KOTA SINGKAWANG',
        ];
        
        return [
            'location_name' => $this->faker->company(),
            'address' => $this->faker->address(),
            'district' => $this->faker->city(),
            'regency' => $this->faker->randomElement($regencies),
            'province' => 'KALIMANTAN BARAT',
            'latitude' => $this->faker->optional()->latitude(),
            'longitude' => $this->faker->optional()->longitude(),
        ];
    }
}
