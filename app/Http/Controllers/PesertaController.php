<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\Attendance;
use App\Models\Registration;
use App\Models\Course;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\CourseSession;

class PesertaController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $startOfMonth = Carbon::now('Asia/Jakarta')->startOfMonth();

        $registrations = Registration::with(['course', 'course.sessions'])
            ->where('user_id', $userId)
            ->get();

        $totalCourses = $registrations->count();
        $coursesThisMonth = $registrations->where('created_at', '>=', $startOfMonth)->count();

        $activeCourses = $registrations
            ->filter(fn($r) => $r->course->status === 'aktif')
            ->map(function ($r) {
                $course = $r->course;
                $totalSessions = $course->sessions->count();

                if ($totalSessions > 0) {
                    $attendedSessions = Attendance::where('registration_id', $r->id)
                        ->whereNotNull('course_session_id')
                        ->count();

                    $progress = round(($attendedSessions / $totalSessions) * 100, 2);

                    $nextSession = $course->sessions()
                        ->whereDate('date', '>=', Carbon::now('Asia/Jakarta'))
                        ->orderBy('date')
                        ->orderBy('time')
                        ->first();
                } else {
                    $attendedSessions = Attendance::where('registration_id', $r->id)
                        ->where('course_id', $course->id)
                        ->count();

                    $progress = round(($attendedSessions / 1) * 100, 2);

                    $nextSession = (object) [
                        'date' => $course->date ?? null,
                        'time' => $course->time ?? null,
                    ];
                }

                return (object) [
                    'course'            => $course->title,
                    'courseInstructor'  => $course->instructor,
                    'total_sessions'    => $totalSessions > 0 ? $totalSessions : 1,
                    'attended_sessions' => $attendedSessions,
                    'progress'          => $progress,
                    'next_session'      => $nextSession,
                ];
            })
            ->take(5);
            
        $todayScheduleFromSessions = CourseSession::whereHas('course.registrations', fn($q) => $q->where('user_id', $userId))
            ->whereDate('date', $today)
            ->with('course')
            ->orderBy('time')
            ->get()
            ->map(function ($session) {
                $dateStr = $session->date->format('Y-m-d');
                $timeStr = is_string($session->time) ? $session->time : $session->time->format('H:i:s');

                return (object)[
                    'title' => $session->title,
                    'time' => $timeStr,
                    'date' => $dateStr,
                    'location' => $session->location ?? '-',
                    'link' => $session->link,
                    'course' => $session->course,
                ];
            });

        $todayScheduleFromCourses = Course::whereHas('registrations', fn($q) => $q->where('user_id', $userId))
            ->whereDoesntHave('sessions')
            ->whereDate('date', $today)
            ->orderBy('time')
            ->get()
            ->map(function ($course) {
                $dateStr = $course->date->format('Y-m-d');
                $timeStr = is_string($course->time) ? $course->time : $course->time->format('H:i:s');

                return (object)[
                    'title' => $course->title,
                    'time' => $timeStr,
                    'date' => $dateStr,
                    'location' => $course->location ?? '-',
                    'link' => $course->link,
                    'course' => $course,
                ];
            });

        $todaySchedule = $todayScheduleFromSessions->concat($todayScheduleFromCourses)->sortBy(function ($item) {
            return \Carbon\Carbon::parse($item->time)->format('H:i');
        })->values();

        $now = Carbon::now('Asia/Jakarta');
        $userRegistrationIds = $registrations->pluck('id')->toArray();

        $allSessionActivities = CourseSession::whereHas('course.registrations', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->with(['course'])
            ->where('date', '<=', $now->format('Y-m-d'))
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->take(10)
            ->get()
            ->map(function ($session) use ($now, $userRegistrationIds) {
                $sessionDate = Carbon::parse($session->date);
                $sessionTime = Carbon::parse($session->time);
                $sessionDateTime = Carbon::create(
                    $sessionDate->year,
                    $sessionDate->month,
                    $sessionDate->day,
                    $sessionTime->hour,
                    $sessionTime->minute,
                    $sessionTime->second,
                    'Asia/Jakarta'
                );

                $twoHoursAfter = $sessionDateTime->copy()->addHours(2);

                $registration = Registration::where('user_id', Auth::id())
                    ->where('course_id', $session->course_id)
                    ->first();

                $attendance = null;
                if ($registration) {
                    $attendance = Attendance::where('registration_id', $registration->id)
                        ->where('course_session_id', $session->id)
                        ->first();
                }

                $statusText = 'Hadir';
                $statusType = 'present';

                if (!$attendance && $now->greaterThan($twoHoursAfter)) {
                    $statusText = 'Tidak Hadir';
                    $statusType = 'absent';
                } elseif ($attendance) {
                    $statusText = 'Hadir';
                    $statusType = 'present';
                } else {
                    $statusText = 'Belum Absen';
                    $statusType = 'pending';
                }

                return (object) [
                    'course' => $session->course,
                    'courseSession' => $session,
                    'attendance' => $attendance,
                    'status_text' => $statusText,
                    'status_type' => $statusType,
                    'session_datetime' => $sessionDateTime,
                    'created_at' => $attendance ? $attendance->created_at : $sessionDateTime,
                    'is_pending' => $statusType === 'pending',
                    'is_overdue' => $statusType === 'absent',
                ];
            });

        $allCourseActivities = Course::whereHas('registrations', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->whereDoesntHave('sessions')
            ->where('date', '<=', $now->format('Y-m-d'))
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->take(10)
            ->get()
            ->map(function ($course) use ($now, $userRegistrationIds) {
                $courseDate = Carbon::parse($course->date);
                $courseTime = Carbon::parse($course->time);
                $courseDateTime = Carbon::create(
                    $courseDate->year,
                    $courseDate->month,
                    $courseDate->day,
                    $courseTime->hour,
                    $courseTime->minute,
                    $courseTime->second,
                    'Asia/Jakarta'
                );

                $twoHoursAfter = $courseDateTime->copy()->addHours(2);

                $registration = Registration::where('user_id', Auth::id())
                    ->where('course_id', $course->id)
                    ->first();

                $attendance = null;
                if ($registration) {
                    $attendance = Attendance::where('registration_id', $registration->id)
                        ->where('course_id', $course->id)
                        ->whereNull('course_session_id')
                        ->first();
                }

                $statusText = 'Hadir';
                $statusType = 'present';

                if (!$attendance && $now->greaterThan($twoHoursAfter)) {
                    $statusText = 'Tidak Hadir';
                    $statusType = 'absent';
                } elseif ($attendance) {
                    $statusText = 'Hadir';
                    $statusType = 'present';
                } else {
                    $statusText = 'Belum Absen';
                    $statusType = 'pending';
                }

                return (object) [
                    'course' => $course,
                    'courseSession' => null,
                    'attendance' => $attendance,
                    'status_text' => $statusText,
                    'status_type' => $statusType,
                    'session_datetime' => $courseDateTime,
                    'created_at' => $attendance ? $attendance->created_at : $courseDateTime,
                    'is_pending' => $statusType === 'pending',
                    'is_overdue' => $statusType === 'absent',
                ];
            });

        $attendanceActivities = $allSessionActivities
            ->concat($allCourseActivities)
            ->filter(function ($activity) {
                return $activity->status_type === 'present' || $activity->status_type === 'absent';
            })
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('user.dashboard', compact(
            'totalCourses',
            'coursesThisMonth',
            'activeCourses',
            'todaySchedule',
            'attendanceActivities'
        ));
    }

    public function history(Request $request)
    {
        $userId = Auth::id();
        $search = $request->get('search');
        $status = $request->get('status');

        $query = Registration::with(['course', 'course.sessions'])
            ->where('user_id', $userId);

        if ($search) {
            $query->whereHas('course', function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('instructor', 'like', '%' . $search . '%');
            });
        }

        if ($status && $status !== 'all') {
            $query->whereHas('course', function ($q) use ($status) {
                $q->where('status', $status);
            });
        }

        $courses = $query->paginate(10)->appends($request->query());

        $courses->getCollection()->transform(function ($registration) {
            $course = $registration->course;
            $totalSessions = $course->sessions->count();

            if ($totalSessions > 0) {
                $attendedSessions = Attendance::where('registration_id', $registration->id)
                    ->whereNotNull('course_session_id')
                    ->count();

                $progress = round(($attendedSessions / $totalSessions) * 100);

                $startDate = $course->sessions->min('date');
                $startTime = $course->sessions->where('date', $startDate)->min('time');
            } else {
                $attendedCourse = Attendance::where('registration_id', $registration->id)
                    ->where('course_id', $course->id)
                    ->exists();

                $progress = $attendedCourse ? 100 : 0;
                $attendedSessions = $attendedCourse ? 1 : 0;

                $startDate = $course->date;
                $startTime = $course->time;
            }

            return (object) [
                'id' => $course->id,
                'title' => $course->title,
                'instructor' => $course->instructor,
                'category' => $course->category,
                'status' => $registration->status,
                'progress' => $progress,
                'total_sessions' => $totalSessions,
                'attended_sessions' => $attendedSessions,
                'start_date' => $startDate,
                'start_time' => $startTime,
                'registration_date' => $registration->created_at,
            ];
        });

        return view('user.courses', compact('courses'));
    }

    public function show($id)
    {
        $userId = Auth::id();

        $registration = Registration::with(['course', 'course.sessions'])
            ->where('user_id', $userId)
            ->where('course_id', $id)
            ->firstOrFail();

        $course = $registration->course;
        $totalSessions = $course->sessions->count();

        if ($totalSessions > 0) {
            $attendedSessions = Attendance::where('registration_id', $registration->id)
                ->whereNotNull('course_session_id')
                ->count();

            $progress = round(($attendedSessions / $totalSessions) * 100);

            $sessions = $course->sessions()
                ->orderBy('date')
                ->orderBy('time')
                ->get()
                ->map(function ($session) use ($registration) {
                    $attendance = Attendance::where('registration_id', $registration->id)
                        ->where('course_session_id', $session->id)
                        ->first();

                    $now = Carbon::now();
                    $sessionDateTime = Carbon::parse(date('Y-m-d', strtotime($session->date)) . ' ' . date('H:i:s', strtotime($session->time)));
                    $canAttend = $now->gte($sessionDateTime) && $now->lt($sessionDateTime->copy()->addHours(2));

                    return (object) [
                        'id' => $session->id,
                        'title' => $session->title,
                        'date' => $session->date,
                        'time' => $session->time,
                        'location' => $session->location,
                        'has_attendance' => (bool) $attendance,
                        'attended_at' => $attendance?->created_at,
                        'can_attend' => $canAttend && !$attendance,
                    ];
                });

            $startInfo = [
                'date' => $course->sessions->min('date'),
                'time' => $course->sessions->where('date', $course->sessions->min('date'))->min('time')
            ];
        } else {
            $attendedSessions = 0;
            $attendedCourse = Attendance::where('registration_id', $registration->id)
                ->where('course_id', $course->id)
                ->exists();

            $progress = $attendedCourse ? 100 : 0;
            $sessions = collect();
            $startInfo = [
                'date' => $course->date,
                'time' => $course->time
            ];
        }

        $hasEvaluation = Evaluation::where('registration_id', $registration->id)->exists();
        $canEvaluate = $progress == 100 && !$hasEvaluation;
        $canDownloadCertificate = $progress == 100
            && $hasEvaluation
            && $registration->hasCertificate();
        $hasCertificate = $registration->hasCertificate();

        return view('user.course-show', compact(
            'course',
            'registration',
            'sessions',
            'progress',
            'totalSessions',
            'attendedSessions',
            'startInfo',
            'canEvaluate',
            'hasEvaluation',
            'canDownloadCertificate'
        ));
    }

    public function showEvaluationForm($courseId)
    {
        $course = Course::findOrFail($courseId);

        $registration = Registration::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();

        $existingEvaluation = Evaluation::where('registration_id', $registration->id)->first();

        if ($existingEvaluation) {
            return redirect()->route('user.courses')->with('warning', 'Anda sudah mengisi evaluasi untuk kursus ini');
        }

        return view('user.evaluation', compact('course', 'registration'));
    }

    public function storeEvaluation(Request $request, $courseId)
    {
        $request->validate([
            'semester_saat_ini' => 'required|in:1-2,3-4,5-6,7 ke atas',
            'pelatihan_diikuti' => 'required|array|min:1',
            'pelatihan_diikuti.*' => 'in:Penulisan CV dan surat lamaran,Simulasi wawancara kerja,Pelatihan personal branding,Pengenalan dunia kerja dan industri,Persiapan studi lanjut,Kewirausahaan,Pelatihan lainnya',
            'waktu_pelatihan' => 'required|in:Dalam 6 bulan terakhir,Dalam 1 tahun terakhir,Lebih dari 1 tahun lalu,hari ini',
            'materi_pemahaman' => 'required|integer|between:1,5',
            'penyelenggaraan_keseluruhan' => 'required|integer|between:1,4',
            'fasilitas_pendukung' => 'required|integer|between:1,5',
            'pemahaman_klhs' => 'required|integer|between:1,5',
            'tujuan_kejelasan' => 'required|integer|between:1,5',
            'manfaat_workshop' => 'required|integer|between:1,5',
            'bersedia_ikut_lagi' => 'required|in:YA,TIDAK',
            'saran_perbaikan' => 'nullable|string|max:2000',
            'pelatihan_dibutuhkan' => 'nullable|string|max:2000'
        ], [
            'semester_saat_ini.required' => 'Semester saat ini wajib dipilih',
            'pelatihan_diikuti.required' => 'Minimal pilih satu pelatihan',
            'pelatihan_diikuti.min' => 'Minimal pilih satu pelatihan',
            'waktu_pelatihan.required' => 'Waktu pelatihan wajib dipilih',
            'materi_pemahaman.required' => 'Penilaian materi pemahaman wajib diisi',
            'penyelenggaraan_keseluruhan.required' => 'Penilaian penyelenggaraan wajib diisi',
            'fasilitas_pendukung.required' => 'Penilaian fasilitas wajib diisi',
            'pemahaman_klhs.required' => 'Penilaian pemahaman KLHS wajib diisi',
            'tujuan_kejelasan.required' => 'Penilaian kejelasan tujuan wajib diisi',
            'manfaat_workshop.required' => 'Penilaian manfaat wajib diisi',
            'bersedia_ikut_lagi.required' => 'Kesediaan mengikuti kegiatan lagi wajib dipilih'
        ]);

        $registration = Registration::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->firstOrFail();

        $existingEvaluation = Evaluation::where('registration_id', $registration->id)->first();

        if ($existingEvaluation) {
            return redirect()->route('user.courses')->with('warning', 'Anda sudah mengisi evaluasi untuk kursus ini');
        }

        Evaluation::create([
            'registration_id' => $registration->id,
            'semester_saat_ini' => $request->semester_saat_ini,
            'pelatihan_diikuti' => $request->pelatihan_diikuti,
            'waktu_pelatihan' => $request->waktu_pelatihan,
            'materi_pemahaman' => $request->materi_pemahaman,
            'penyelenggaraan_keseluruhan' => $request->penyelenggaraan_keseluruhan,
            'fasilitas_pendukung' => $request->fasilitas_pendukung,
            'pemahaman_klhs' => $request->pemahaman_klhs,
            'tujuan_kejelasan' => $request->tujuan_kejelasan,
            'manfaat_workshop' => $request->manfaat_workshop,
            'bersedia_ikut_lagi' => $request->bersedia_ikut_lagi,
            'saran_perbaikan' => $request->saran_perbaikan,
            'pelatihan_dibutuhkan' => $request->pelatihan_dibutuhkan
        ]);

        return redirect()->route('user.courses-show', $courseId)->with('success', 'Evaluasi berhasil dikirim. Terima kasih atas feedback Anda!');
    }
    public function download(Registration $registration)
    {
        if (!$registration->certificate) {
            return back()->with('error', 'Sertifikat belum tersedia.');
        }

        $path = storage_path('app/public/' . $registration->certificate->file_path);

        if (!file_exists($path)) {
            return back()->with('error', 'File sertifikat tidak ditemukan.');
        }

        $courseName = Str::slug($registration->course->title ?? $registration->course->name, '_');
        $userName   = Str::slug($registration->user->name, '_');

        $fileName = "{$courseName}_{$userName}.pdf";

        return response()->download($path, $fileName);
    }
}
