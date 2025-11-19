<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistrationFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement(['Mahasiswa', 'Alumni']);
        
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'institution' => fake()->company(),
            'institution_category' => $category,
            'phone' => fake()->phoneNumber(),
        ];
    }
}