<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SuspectFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'nik' => $this->faker->unique()->numerify('################'),
            'alias' => $this->faker->optional()->firstName(),
            'father_name' => $this->faker->optional()->name('male'),
            'nationality' => 'Indonesia',
            'age' => $this->faker->numberBetween(18, 80),
            'gender' => $this->faker->randomElement(['laki-laki', 'perempuan']),
            'birth_place' => $this->faker->city(),
            'date_of_birth' => $this->faker->date(),
            'address' => $this->faker->address(),
            'occupation' => $this->faker->jobTitle(),
            'phone_number' => $this->faker->optional()->phoneNumber(),
        ];
    }
}
