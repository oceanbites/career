<?php

namespace Database\Seeders;

use App\Models\{User, Course, Registration, CourseSession, Attendance};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $peserta = User::factory()->peserta()->create([
            'name' => 'Test Peserta',
            'email' => 'peserta@example.com',
        ]);

        User::factory(20)->peserta()->create();

        $courses = Course::factory(5)->active()->create();

        $user = User::factory()->create();
        foreach ($courses as $course) {
            Registration::factory()->create([
                'user_id'   => $user->id,
                'course_id' => $course->id,
            ]);
        }

        foreach ($courses->take(3) as $course) {
            $registrations = Registration::factory(rand(5, 10))->create([
                'course_id' => $course->id,
            ]);

            Attendance::factory()->create([
                'registration_id'   => $registrations->random()->id,
                'course_id'         => $course->id,
                'course_session_id' => null,
                'created_at'        => now(),
            ]);
        }

        foreach ($courses->skip(3) as $course) {
            $sessions = CourseSession::factory(3)->create([
                'course_id' => $course->id,
            ]);

            $registrations = Registration::factory(rand(5, 15))->create([
                'course_id' => $course->id,
            ]);

            foreach ($sessions as $session) {
                foreach ($registrations as $registration) {
                    if (rand(0, 100) < 70) {
                        Attendance::factory()->create([
                            'registration_id'   => $registration->id,
                            'course_session_id' => $session->id,
                            'course_id'         => null,
                        ]);
                    }
                }
            }

            Attendance::factory()->create([
                'registration_id'   => $registrations->random()->id,
                'course_session_id' => $sessions->random()->id,
                'course_id'         => null,
                'created_at'        => now(),
            ]);
        }


        Course::factory(3)->completed()->create();
    }
}
