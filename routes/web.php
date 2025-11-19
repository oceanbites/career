<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Carbon;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Registration;
use App\Models\CourseSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;


Route::view('/absen', 'user.attedance');
Route::get('/', [LandingController::class, 'index'])->name('beranda');


Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);

    Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


Route::get('list-courses', [LandingController::class, 'available'])->name('courses.available');
Route::get('courses-show/{course}', [LandingController::class, 'show'])->name('courses-show.landing');
Route::get('courses/search', [LandingController::class, 'searchCourses'])->name('courses.search');
Route::get('courses/category/{category?}', [LandingController::class, 'filterByCategory'])->name('courses.category');

Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('courses', CourseController::class);
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/courses/{course}/sessions/{session}/qr', [AdminController::class, 'generateAttendanceQR'])->name('courses');
    Route::get('/courses/{course}/qr', [AdminController::class, 'generateAttendanceQR'])->name('courses.qr');
    Route::post('/courses/{course}/toggle-status', [AdminController::class, 'toggleCourseStatus'])->name('courses.toggle-status');
    Route::get('/courses/{course}/participants', [AdminController::class, 'peserta'])
        ->name('courses.participants');
    Route::post('certificates/{registration}/upload', [AdminController::class, 'upload'])->name('certificates.upload');
    Route::get('/courses/{course}/evaluations', [AdminController::class, 'showEvaluation'])->name('courses.evaluations');
    Route::post('/course-sessions/{session}/update-link', [CourseController::class, 'updateLink'])->name('course-sessions.update-link');
    Route::post('/courses/{course}/update-link', [CourseController::class, 'updateLinkCourse'])->name('course.update-link');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/profile/edit', [AuthController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password.update');

    Route::middleware(['role:peserta'])->group(function () {
        Route::get('/dashboard-peserta', [PesertaController::class, 'index'])
            ->name('user.dashboard');
        Route::get('/riwayat-kursus-anda', [PesertaController::class, 'history'])
            ->name('user.courses');
        Route::get('/riwayat-kursus/{course}', [PesertaController::class, 'show'])
            ->name('user.courses-show');

        Route::get('/courses/{course}/register', [LandingController::class, 'registrasi'])
            ->name('courses.register.form');
        Route::post('courses/{course}/register', [LandingController::class, 'store'])->name('courses.register');

        Route::get('/courses/{course}/evaluation', [PesertaController::class, 'showEvaluationForm'])->name('user.courses.evaluation');
        Route::post('/courses/{course}/evaluation', [PesertaController::class, 'storeEvaluation'])->name('courses.evaluation.store');

        Route::get('certificates/{registration}/download', [PesertaController::class, 'download'])
            ->name('certificates.download');

        Route::get('/attendance/{token}', function ($token) {
            $data = Cache::get("attendance_{$token}");

            if (!$data) {
                return redirect()->route('user.courses')->with('error', 'Link absensi tidak valid atau sudah kadaluarsa');
            }

            if (!Auth::check()) {
                session(['attendance_token' => $token]);
                return redirect()->route('login')->with('message', 'Silakan login untuk absen');
            }

            $user = Auth::user();

            $registration = Registration::where('user_id', $user->id)
                ->where('course_id', $data['course_id'])
                ->first();

            if (!$registration) {
                return redirect()->route('user.courses')->with('error', 'Anda belum terdaftar di course: ' . $data['course_name']);
            }

            $existingAttendance = Attendance::where('registration_id', $registration->id)
                ->when($data['session_id'], function ($query) use ($data) {
                    return $query->where('course_session_id', $data['session_id']);
                }, function ($query) use ($data) {
                    return $query->where('course_id', $data['course_id']);
                })
                ->whereDate('created_at', today())
                ->first();

            if ($existingAttendance) {
                $sessionText = $data['session_name'] ? ' - ' . $data['session_name'] : '';
                return redirect()->route('user.courses')->with('warning', 'Anda sudah absen untuk course: ' . $data['course_name'] . $sessionText);
            }

            $status = 'hadir';
            $statusText = 'Tepat Waktu';
            $now = Carbon::now('Asia/Jakarta');

            if ($data['session_id']) {
                $session = CourseSession::find($data['session_id']);
                if ($session) {
                    $dateStr = $session->date->format('Y-m-d');
                    $timeStr = is_string($session->time) ? $session->time : $session->time->format('H:i:s');
                    $sessionDateTime = \Carbon\Carbon::parse($dateStr . ' ' . $timeStr, 'Asia/Jakarta');

                    if ($now->isAfter($sessionDateTime->copy()->addHours(2))) {
                        $sessionText = $data['session_name'] ? ' - ' . $data['session_name'] : '';
                        return redirect()->route('user.courses')->with('error', "Absensi ditolak untuk course: {$data['course_name']}{$sessionText}. Terlambat Lebih dari 2 Jam.");
                    } elseif ($now->isAfter($sessionDateTime)) {
                        $minutesLate = abs(round($sessionDateTime->diffInMinutes($now)));
                        $status = 'hadir';
                        $statusText = "Terlambat {$minutesLate} Menit";
                    }
                }
            } else {
                $course = Course::find($data['course_id']);
                if ($course) {
                    $dateStr = $course->date->format('Y-m-d');
                    $timeStr = is_string($course->time) ? $course->time : $course->time->format('H:i:s');
                    $courseDateTime = \Carbon\Carbon::parse($dateStr . ' ' . $timeStr, 'Asia/Jakarta');

                    if ($now->isAfter($courseDateTime->copy()->addHours(2))) {
                        return redirect()->route('user.courses')->with('error', "Absensi ditolak untuk course: {$data['course_name']}. Terlambat Lebih dari 2 Jam.");
                    } elseif ($now->isAfter($courseDateTime)) {
                        $minutesLate = abs(round($courseDateTime->diffInMinutes($now)));
                        $status = 'hadir';
                        // $statusText = "Terlambat {$minutesLate} Menit";
                    }
                }
            }

            Attendance::create([
                'registration_id' => $registration->id,
                'course_id' => $data['session_id'] ? null : $data['course_id'],
                'course_session_id' => $data['session_id'],
                'status' => $status,
            ]);

            $sessionText = $data['session_name'] ? ' - ' . $data['session_name'] : '';

            return redirect()->route('user.courses')->with('success', "Berhasil absen untuk course: {$data['course_name']}{$sessionText} (Status: Hadir)");
        });
    });
});
