<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Registration;
use App\Models\CourseSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition()
    {
        return [
            'registration_id' => Registration::factory(),
            'course_session_id' => CourseSession::factory(),
            'status' => $this->faker->randomElement(['hadir']),
        ];
    }
}
