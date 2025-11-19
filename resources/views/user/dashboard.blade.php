@extends('layouts.dashboard')

@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas pembelajaran Anda')

@section('dashboard-content')
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-accent rounded-xl flex items-center justify-center">
                            <i class="fas fa-book text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-primary">{{ $totalCourses }}</h3>
                            <p class="text-gray-600 font-medium">Total Kursus</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-accent rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-primary">{{ $coursesThisMonth }}</h3>
                            <p class="text-gray-600 font-medium">Bulan Ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-primary">Kursus Sedang Berlangsung</h3>
                        <a href="{{ route('user.courses') }}"
                            class="text-secondary hover:text-primary transition duration-300 font-medium">
                            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    @forelse ($activeCourses as $course)
                        <div
                            class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-accent/20 transition-all duration-300">
                            <div class="w-16 h-16 gradient-bg rounded-xl flex items-center justify-center mr-4 shadow-md">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-primary mb-1">{{ $course->course }}</p>
                                <p class="text-sm text-gray-600 mb-2">{{ $course->courseInstructor }}</p>
                                <div class="flex items-center space-x-4">
                                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                                        <div class="bg-primary h-2 rounded-full" style="width: {{ $course->progress }}%">
                                        </div>
                                    </div>
                                    <span class="text-sm font-medium text-primary">{{ $course->progress }}%</span>
                                </div>
                            </div>
                            <div class="text-right">
                                @if ($course->next_session)
                                    <p class="text-sm font-medium text-primary">
                                        @php
                                            $date = $course->next_session->date;
                                            $time = $course->next_session->time;
                                            $dateStr = $date->format('Y-m-d');
                                            $timeStr = is_string($time) ? $time : $time->format('H:i:s');

                                            $sessionDateTime = \Carbon\Carbon::parse(
                                                $dateStr . ' ' . $timeStr,
                                                'Asia/Jakarta',
                                            );
                                            echo $sessionDateTime->diffForHumans();
                                        @endphp
                                    </p>
                                    <p class="text-xs text-gray-500">Sesi Berikutnya</p>
                                @else
                                    <p class="text-sm font-medium text-gray-500">Selesai</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <i class="fas fa-book-open text-gray-300 text-4xl mb-4"></i>
                            <p class="text-gray-500">Belum ada kursus aktif</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>


        <div class="space-y-8">
            <div class="bg-primary rounded-2xl p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-lg mb-2">Jadwal Hari Ini</h3>
                        <p class="text-white/80 text-sm">{{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</p>
                    </div>
                    <i class="fas fa-calendar-day text-2xl text-white"></i>
                </div>
                <div class="space-y-3">
                    @forelse ($todaySchedule as $schedule)
                        @php
                            $now = now();

                            try {
                                $dateStr = $schedule->date;
                                $timeStr = $schedule->time;

                                $cleanTime = preg_replace('/[^0-9:]/', '', $timeStr);
                                if (strlen($cleanTime) > 8) {
                                    $cleanTime = substr($cleanTime, -8);
                                }

                                $scheduleDateTime = \Carbon\Carbon::parse($dateStr . ' ' . $cleanTime);
                                $start = $scheduleDateTime->copy();
                                $end = $scheduleDateTime->copy()->addHours(2);
                                $isActive = $now->between($start, $end);
                                $hasLink = !empty($schedule->link);
                            } catch (Exception $e) {
                                $isActive = false;
                                $hasLink = false;
                            }
                        @endphp
                        <div
                            class="bg-white/10 backdrop-blur-sm rounded-lg p-3 {{ $isActive && $hasLink ? 'ring-2 ring-white/50' : '' }}">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-sm truncate">
                                        {{ $schedule->title }}
                                    </p>
                                    <p class="text-xs text-white/70 truncate">{{ $schedule->location }}</p>
                                </div>

                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <span class="text-xs bg-white/20 px-2 py-1 rounded-full whitespace-nowrap">
                                        @php
                                            try {
                                                echo \Carbon\Carbon::parse($schedule->time)->format('H:i');
                                            } catch (Exception $e) {
                                                echo '--:--';
                                            }
                                        @endphp
                                    </span>

                                    @if ($isActive && $hasLink)
                                        <a href="{{ $schedule->link }}" target="_blank"
                                            class="relative w-8 h-8 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center transition-all group">
                                            <i class="fas fa-video text-white text-sm"></i>
                                            <span class="absolute inset-0 rounded-full bg-white/30 animate-ping"></span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 text-center">
                            <p class="text-sm text-white/70">Tidak ada jadwal hari ini</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-primary">Aktivitas Absensi</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse ($attendanceActivities as $activity)
                            <div
                                class="flex items-center space-x-4 p-3 rounded-lg {{ $activity->is_overdue ? 'bg-red-50 border border-red-200' : 'bg-green-50 border border-green-200' }}">
                                <div
                                    class="w-10 h-10 {{ $activity->is_overdue ? 'bg-red-500' : 'bg-green-500' }} rounded-full flex items-center justify-center flex-shrink-0">
                                    <i
                                        class="fas {{ $activity->is_overdue ? 'fa-exclamation' : 'fa-check' }} text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm">
                                        <span class="font-medium">{{ $activity->status_text }}</span>
                                        untuk "{{ $activity->course->title }}"
                                        @if (!empty($activity->courseSession?->title))
                                            - {{ $activity->courseSession->title }}
                                        @endif
                                    </p>

                                    @if ($activity->courseSession?->date && $activity->courseSession?->time)
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($activity->courseSession->date)->translatedFormat('d M Y') }}
                                            {{ \Carbon\Carbon::parse($activity->courseSession->time)->format('H:i') }}
                                        </p>
                                    @endif
                                </div>
                                @if ($activity->is_overdue)
                                    <div class="text-right">
                                        <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Tidak
                                            Hadir</span>
                                    </div>
                                @else
                                    <div class="text-right">
                                        <span
                                            class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Hadir</span>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <i class="fas fa-user-check text-gray-300 text-4xl mb-4"></i>
                                <p class="text-gray-500">Belum ada aktivitas absensi</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes ping {

            75%,
            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        .animate-ping {
            animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
    </style>
    <script>
        setInterval(function() {
            const now = new Date();
            const pendingElements = document.querySelectorAll('[data-session-time]');

            pendingElements.forEach(function(element) {
                const sessionTime = new Date(element.dataset.sessionTime);
                const oneHourLater = new Date(sessionTime.getTime() + (60 * 60 * 1000));

                if (now >= sessionTime && now < oneHourLater) {
                    element.classList.add('bg-yellow-50', 'border', 'border-yellow-200');
                    element.querySelector('.status-icon').className =
                        'w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center flex-shrink-0';
                } else if (now >= oneHourLater && !element.querySelector('[data-attended]')) {
                    element.classList.add('bg-red-50', 'border', 'border-red-200');
                    element.querySelector('.status-icon').className =
                        'w-10 h-10 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0';
                }
            });
        }, 60000);
    </script>
@endsection
