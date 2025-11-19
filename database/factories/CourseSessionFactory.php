<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(4),
            'date' => fake()->randomElement([
                fake()->dateTimeBetween('-1 month', 'now'),
                fake()->dateTimeBetween('now', '+1 month'),
                fake()->dateTimeBetween('+1 month', '+2 months'),
            ]),
            'time' => fake()->time(),
            'location' => fake()->address(),
            'keterangan' => fake()->optional()->paragraph(),
        ];
    }
}
