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

                if (!$imagePath) {
                    throw new \Exception('Gagal menyimpan gambar kursus');
                }
            }

            $instructorPath = null;
            if ($request->hasFile('profile_instructor')) {
                $instructor = $request->file('profile_instructor');
                $instructorName = 'profile_' . time() . '_' . Str::random(10) . '.' . $instructor->getClientOriginalExtension();
                $instructorPath = $instructor->storeAs('profile', $instructorName, 'public');

                if (!$instructorPath) {
                    throw new \Exception('Gagal menyimpan foto profil instruktur');
                }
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

            if (!$course) {
                throw new \Exception('Gagal membuat data kursus');
            }

            $sessionCount = 0;
            if (!empty($validated['sessions'])) {
                foreach ($validated['sessions'] as $sessionData) {
                    if (empty($sessionData['title'])) continue;

                    $session = CourseSession::create([
                        'course_id' => $course->id,
                        'title' => $sessionData['title'],
                        'date' => $sessionData['date'] ?? null,
                        'time' => $sessionData['time'] ?? null,
                        'location' => $sessionData['location'] ?? null,
                        'link' => $sessionData['link'] ?? null,
                        'keterangan' => $sessionData['keterangan'] ?? null,
                    ]);

                    if (!$session) {
                        throw new \Exception('Gagal membuat sesi kursus');
                    }

                    $sessionCount++;
                }
            }

            DB::commit();

            return redirect()->route('admin.courses')
                ->with('success', 'Kursus berhasil dibuat');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            if (isset($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            if (isset($instructorPath) && Storage::disk('public')->exists($instructorPath)) {
                Storage::disk('public')->delete($instructorPath);
            }

            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            if (isset($instructorPath) && Storage::disk('public')->exists($instructorPath)) {
                Storage::disk('public')->delete($instructorPath);
            }

            return redirect()->back()
                ->with('error', 'Gagal menyimpan kursus. ' . $e->getMessage())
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
            $oldImagePath = $course->image;
            $imagePath = $course->image;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = 'course_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('courses', $imageName, 'public');

                if (!$imagePath) {
                    throw new \Exception('Gagal menyimpan gambar kursus baru');
                }

                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            }

            $oldInstructorPath = $course->profile_instructor;
            $instructorPath = $course->profile_instructor;

            if ($request->hasFile('profile_instructor')) {
                $instructor = $request->file('profile_instructor');
                $instructorName = 'profile_' . time() . '_' . Str::random(10) . '.' . $instructor->getClientOriginalExtension();
                $instructorPath = $instructor->storeAs('profile', $instructorName, 'public');

                if (!$instructorPath) {
                    throw new \Exception('Gagal menyimpan foto profil instruktur baru');
                }

                if ($oldInstructorPath && Storage::disk('public')->exists($oldInstructorPath)) {
                    Storage::disk('public')->delete($oldInstructorPath);
                }
            }

            $updateResult = $course->update([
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

            if (!$updateResult) {
                throw new \Exception('Gagal mengupdate data kursus');
            }

            $course->sessions()->delete();

            $sessionCount = 0;
            if (isset($validated['sessions'])) {
                foreach ($validated['sessions'] as $sessionData) {
                    if (empty($sessionData['title'])) continue;

                    $session = CourseSession::create([
                        'course_id' => $course->id,
                        'title' => $sessionData['title'],
                        'date' => $sessionData['date'] ?? null,
                        'time' => $sessionData['time'] ?? null,
                        'link' => $sessionData['link'] ?? null,
                        'location' => $sessionData['location'] ?? null,
                        'keterangan' => $sessionData['keterangan'] ?? null,
                    ]);

                    if (!$session) {
                        throw new \Exception('Gagal membuat sesi kursus');
                    }

                    $sessionCount++;
                }
            }

            DB::commit();

            $message = 'Kursus berhasil diperbarui';
            if ($sessionCount > 0) {
                $message .= ' dengan ' . $sessionCount . ' sesi';
            }

            return redirect()->route('admin.courses')
                ->with('success', $message);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            if (isset($imagePath) && $imagePath !== $oldImagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            if (isset($instructorPath) && $instructorPath !== $oldInstructorPath && Storage::disk('public')->exists($instructorPath)) {
                Storage::disk('public')->delete($instructorPath);
            }

            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($imagePath) && $imagePath !== $oldImagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            if (isset($instructorPath) && $instructorPath !== $oldInstructorPath && Storage::disk('public')->exists($instructorPath)) {
                Storage::disk('public')->delete($instructorPath);
            }

            return redirect()->back()
                ->with('error', 'Gagal memperbarui kursus. ' . $e->getMessage())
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
