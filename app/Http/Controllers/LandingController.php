<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Carbon;

class LandingController extends Controller

{

    public function index()
    {
        $query = Course::where('status', 'aktif')->withCount('registrations');

        $hasRegistrations = $query->clone()->having('registrations_count', '>', 0)->exists();

        if ($hasRegistrations) {
            $courses = $query->orderByDesc('registrations_count')->take(6)->get();
        } else {
            $courses = $query->orderByDesc('created_at')->take(6)->get();
        }

        return view('landing.landing', compact('courses'));
    }


    public function available(Request $request)
    {
        $query = Course::where('status', 'aktif')->orderByDesc('created_at')->withCount('registrations');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('instructor', 'LIKE', "%{$searchTerm}%");
            });
        }
        if ($request->filled('category') && $request->category !== 'all' && $request->category !== '') {
            $query->where('category', $request->category);
        }

        $sortBy = $request->get('sort');

        if ($sortBy === 'a-z') {
            $query->orderBy('title', 'asc');
        } elseif ($sortBy === 'z-a') {
            $query->orderBy('title', 'desc');
        } else {
            $query->orderBy('title', 'asc');
        }

        $categories = Course::where('status', 'aktif')
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->sort();

        $courses = $query->paginate(12)->withQueryString();

        $filters = [
            'search' => $request->search,
            'category' => $request->category, 
            'sort' => $sortBy,
        ];

        return view('landing.courses', compact('courses', 'categories', 'filters'));
    }

    public function show(Course $course)
    {
        $course->load(['registrations.user', 'sessions']);
        return view('landing.course-show', compact('course'));
    }
    public function registrasi(Course $course)
    {
        if ($course->isFull()) {
            return back()->with('error', 'Kursus sudah penuh.');
        }

        if (!$course->isActive()) {
            return back()->with('error', 'Kursus tidak aktif.');
        }
        if (Carbon::now()->gt(Carbon::parse($course->registration_deadline))) {
            return back()->with('error', 'Pendaftaran sudah ditutup.');
        }

        $existingRegistration = Registration::where([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
        ])->exists();

        if ($existingRegistration) {
            return back()->with('error', 'Anda sudah terdaftar di kursus ini.');
        }

        return view('landing.register', compact('course'));
    }
    public function store(Request $request, Course $course)
    {
        if ($course->isFull()) {
            return back()->with('error', 'Course is full.');
        }

        if (!$course->isActive()) {
            return back()->with('error', 'Course is not active.');
        }

        $existingRegistration = Registration::where([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
        ])->exists();

        if ($existingRegistration) {
            return back()->with('error', 'You are already registered for this course.');
        }

        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'institution_category' => 'required|in:Mahasiswa,Alumni',
            'phone' => 'nullable|string|max:20',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['course_id'] = $course->id;

        Registration::create($validated);

        return redirect()->route('beranda')
            ->with('success', 'Successfully registered for the course.');
    }
}
