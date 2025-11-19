<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraphs(3, true),
            'requirements' => fake()->paragraph(),
            'quota' => fake()->numberBetween(10, 100),
            'duration' => fake()->randomElement(['2 jam', '4 jam', '1 hari', '2 hari', '1 minggu']),
            'instructor' => fake()->name(),
            'date' => fake()->dateTimeBetween('now', '+3 months'),
            'registration_deadline' => fake()->dateTimeBetween('now', '+1 months'),
            'time' => fake()->time(),
            'location' => fake()->address(),
            'status' => fake()->randomElement(['aktif', 'selesai']),
            'category' => fake()->randomElement(['Workshop', 'Teknologi & Digital Skills', 'Pengembangan Karir', 'Job Fair', 'Industry Training', 'Study Preparation']),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aktif',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'selesai',
        ]);
    }
}