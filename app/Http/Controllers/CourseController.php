<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Registration;

class CourseController extends Controller
{

    public function create()
    {
        return view('admin.course-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'quota' => 'required|integer|min:1',
            'category' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'instructor' => 'required|string|max:255',
            'registration_deadline' => 'required|date',
            'status' => 'required|in:aktif,selesai',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'profile_instructor' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'date' => 'nullable|date',
            'link' => 'nullable|url',
            'time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'sessions' => 'nullable|array',
            'sessions.*.title' => 'nullable|string|max:255',
            'sessions.*.date' => 'nullable|date',
            'sessions.*.time' => 'nullable|date_format:H:i',
            'sessions.*.link' => 'nullable|url',
            'sessions.*.location' => 'nullable|string|max:255',
            'sessions.*.keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = 'course_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('courses', $imageName, 'public');
            }

            $instructorPath = null;
            if ($request->hasFile('profile_instructor')) {
                $instructor = $request->file('profile_instructor');
                $instructorName = 'profile_' . time() . '_' . Str::random(10) . '.' . $instructor->getClientOriginalExtension();
                $instructorPath = $instructor->storeAs('profile', $instructorName, 'public');
            }

            $course = Course::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'requirements' => $validated['requirements'] ?? null,
                'quota' => $validated['quota'],
                'category' => $validated['category'],
                'duration' => $validated['duration'],
                'instructor' => $validated['instructor'],
                'registration_deadline' => $validated['registration_deadline'],
                'status' => $validated['status'],
                'link' => $validated['link'] ?? null,
                'image' => $imagePath,
                'profile_instructor' => $instructorPath,
                'date' => $validated['date'] ?? null,
                'time' => $validated['time'] ?? null,
                'location' => $validated['location'] ?? null,
            ]);

            if (!empty($validated['sessions'])) {
                foreach ($validated['sessions'] as $sessionData) {
                    if (empty($sessionData['title'])) continue;

                    CourseSession::create([
                        'course_id' => $course->id,
                        'title' => $sessionData['title'],
                        'date' => $sessionData['date'] ?? null,
                        'time' => $sessionData['time'] ?? null,
                        'location' => $sessionData['location'] ?? null,
                        'link' => $sessionData['link'] ?? null,
                        'keterangan' => $sessionData['keterangan'] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.courses')
                ->with('success', 'Kursus berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            if (isset($instructorPath) && Storage::disk('public')->exists($instructorPath)) {
                Storage::disk('public')->delete($instructorPath);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }


    public function show(Course $course)
    {
        $course->load(['sessions']);
        return view('admin.course-show', compact('course'));
    }

    public function edit(Course $course)
    {
        $course->load('sessions');

        $course->sessions->transform(function ($session) {
            if ($session->date) {
                $session->date = $session->date->format('Y-m-d');
            }
            if ($session->time) {
                $session->time = \Carbon\Carbon::parse($session->time)->format('H:i');
            }
            return $session;
        });

        return view('admin.course-edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'quota' => 'required|integer|min:1',
            'category' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'instructor' => 'required|string|max:255',
            'registration_deadline' => 'required|date',
            'status' => 'required|in:aktif,selesai',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'profile_instructor' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'date' => 'nullable|date',
            'link' => 'nullable|url',
            'time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'sessions' => 'nullable|array',
            'sessions.*.title' => 'nullable|string|max:255',
            'sessions.*.date' => 'nullable|date',
            'sessions.*.link' => 'nullable|url',
            'sessions.*.time' => 'nullable|date_format:H:i',
            'sessions.*.location' => 'nullable|string|max:255',
            'sessions.*.keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $imagePath = $course->image;

            if ($request->hasFile('image')) {
                if ($course->image && Storage::disk('public')->exists($course->image)) {
                    Storage::disk('public')->delete($course->image);
                }

                $image = $request->file('image');
                $imageName = 'course_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('courses', $imageName, 'public');
            }

            $instructorPath = $course->profile_instructor;

            if ($request->hasFile('profile_instructor')) {
                if ($course->profile_instructor && Storage::disk('public')->exists($course->profile_instructor)) {
                    Storage::disk('public')->delete($course->profile_instructor);
                }

                $instructor = $request->file('profile_instructor');
                $instructorName = 'profile_' . time() . '_' . Str::random(10) . '.' . $instructor->getClientOriginalExtension();
                $instructorPath = $instructor->storeAs('profile', $instructorName, 'public');
            }

            $course->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'requirements' => $validated['requirements'] ?? null,
                'quota' => $validated['quota'],
                'category' => $validated['category'],
                'duration' => $validated['duration'],
                'instructor' => $validated['instructor'],
                'link' => $validated['link'] ?? null,
                'registration_deadline' => $validated['registration_deadline'],
                'status' => $validated['status'],
                'image' => $imagePath,
                'profile_instructor' => $instructorPath,
                'date' => $validated['date'] ?? null,
                'time' => $validated['time'] ?? null,
                'location' => $validated['location'] ?? null,
            ]);

            $course->sessions()->delete();

            if (isset($validated['sessions'])) {
                foreach ($validated['sessions'] as $sessionData) {
                    if (empty($sessionData['title'])) continue;

                    CourseSession::create([
                        'course_id' => $course->id,
                        'title' => $sessionData['title'],
                        'date' => $sessionData['date'] ?? null,
                        'time' => $sessionData['time'] ?? null,
                        'link' => $sessionData['link'] ?? null,
                        'location' => $sessionData['location'] ?? null,
                        'keterangan' => $sessionData['keterangan'] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.courses')
                ->with('success', 'Kursus berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Course $course)
    {
        if ($course->image && Storage::disk('public')->exists($course->image)) {
            Storage::disk('public')->delete($course->image);
        }

        if ($course->profile_instructor && Storage::disk('public')->exists($course->profile_instructor)) {
            Storage::disk('public')->delete($course->profile_instructor);
        }

        $course->delete();
        return redirect()->route('admin.courses')->with('success', 'Course deleted successfully.');
    }

    public function updateLink(Request $request, CourseSession $session)
    {
        $validated = $request->validate([
            'link' => 'required|url'
        ]);

        $session->update(['link' => $validated['link']]);

        return response()->json(['success' => true]);
    }

    public function updateLinkCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'link' => 'required|url'
        ]);

        $course->update(['link' => $validated['link']]);

        return response()->json(['success' => true]);
    }
}
