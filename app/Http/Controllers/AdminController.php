<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Registration;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Attendance;
use App\Models\CourseSession;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Models\Certificate;
use Illuminate\Support\Str;

class AdminController extends Controller
{

    public function dashboard()
    {
        $courses = Course::with('registrations')->latest()->take(10)->get();
        $totalCourses = Course::count();
        $totalStudents = Registration::count();
        $ongoingCourses = Course::where('status', 'aktif')->count();

        $recentRegistrations = Registration::with(['user', 'course'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'courses',
            'totalCourses',
            'totalStudents',
            'ongoingCourses',
            'recentRegistrations'
        ));
    }
    public function courses(Request $request)
    {
        $query = Course::with('registrations');
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }
        $courses = $query->latest()->paginate(12);
        return view('admin.courses', compact('courses'));
    }

    public function toggleCourseStatus(Request $request, Course $course)
    {
        $request->validate([
            'status' => 'required|in:aktif,selesai'
        ]);

        $course->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status kursus berhasil diubah',
            'status' => $course->status
        ]);
    }
    public function peserta($courseId)
    {
        $course = Course::with(['registrations.user', 'sessions'])->findOrFail($courseId);

        $search = request()->get('search');

        $participants = $course->registrations->map(function ($registration) use ($course) {
            $now = now();

            if ($course->sessions->count() > 0) {
                $sessions = $course->sessions;
                $totalSessions = $sessions->count();

                $attendedSessions = $registration->attendances()->count();

                $pastSessions = $sessions->filter(fn($s) => $s->date <= $now);

                $allPastIds = $pastSessions->pluck('id')->toArray();
                $attendedIds = $registration->attendances()->pluck('course_session_id')->toArray();

                $missedSessions = $pastSessions
                    ->whereIn('id', array_diff($allPastIds, $attendedIds))
                    ->pluck('title')
                    ->toArray();
            } else {
                $totalSessions = $course->date ? 1 : 0;
                $attendedSessions = $registration->attendances()->count();

                $missedSessions = [];
                if ($course->date && $course->date <= $now && $attendedSessions == 0) {
                    $missedSessions = [1];
                }
            }

            $attendancePercentage = $totalSessions ? ($attendedSessions / $totalSessions) * 100 : 0;

            return (object) [
                'id' => $registration->id,
                'user' => $registration->user,
                'attended_sessions' => $attendedSessions,
                'total_sessions' => $totalSessions,
                'attendance_percentage' => $attendancePercentage,
                'certificate_path' => $registration->certificate?->file_path,
                'missed_sessions' => $missedSessions,
                'missed_count' => count($missedSessions),
                'institution' => $registration->institution,
                'institution_category' => $registration->institution_category,
                'phone' => $registration->phone,
            ];
        });

        if ($search) {
            $participants = $participants->filter(function ($p) use ($search) {
                return str_contains(strtolower($p->user->name), strtolower($search))
                    || str_contains(strtolower($p->institution ?? ''), strtolower($search))
                    || str_contains(strtolower($p->phone ?? ''), strtolower($search));
            });
        }

        $participants = collect($participants)->sortByDesc('attendance_percentage')->values();

        $perPage = 9;
        $page = request()->get('page', 1);
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $participants->forPage($page, $perPage),
            $participants->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.peserta', [
            'course' => $course,
            'participants' => $paginated,
            'search' => $search,
        ]);
    }

    public function generateAttendanceQR(Course $course, ?CourseSession $session = null)
    {
        $token = Str::random(32);

        $attendanceData = [
            'course_id' => $course->id,
            'course_name' => $course->title,
            'session_id' => $session?->id,
            'session_name' => $session?->title,
        ];

        Cache::put("attendance_{$token}", $attendanceData, now()->addHours(2));

        $attendanceUrl = url("/attendance/{$token}");

        $qrCode = QrCode::size(400)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($attendanceUrl);

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }

    protected function authenticated(Request $request, $user)
    {
        if (session()->has('attendance_token')) {
            $token = session()->pull('attendance_token');
            return redirect("/attendance/{$token}");
        }

        return redirect()->intended('/dashboard');
    }
    public function upload(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($registration->certificate) {
            Storage::disk('public')->delete($registration->certificate->file_path);
            $registration->certificate->delete();
        }

        $file = $request->file('certificate');
        $filename = time() . '_' . $registration->id . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('certificates', $filename, 'public');

        Certificate::create([
            'registration_id' => $registration->id,
            'file_path' => $path,
            'issued_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Certificate uploaded successfully.'
        ]);
    }
    public function showEvaluation(Request $request, $courseId)
    {
        $course = Course::with(['registrations.user', 'registrations.evaluation'])
            ->findOrFail($courseId);

        $search = $request->get('search');

        $evaluations = Evaluation::with(['registration.user'])
            ->whereHas('registration', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            })
            ->when($search, function ($q) use ($search) {
                $q->whereHas('registration.user', function ($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('message', 'like', "%{$search}%");
            })
            ->paginate(10);


        return view('admin.evaluation-show', [
            'course' => $course,
            'evaluations' => $evaluations,
            'search' => $search,
        ]);
    }
}
