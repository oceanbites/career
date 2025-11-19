@extends('layouts.dashboard')

@section('page-title', $course->title)
@section('page-description', 'Detail kursus dan sesi pembelajaran')

@section('dashboard-content')
    <div class="space-y-4 sm:space-y-6 px-2 sm:px-0">
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
                <div class="flex-1 min-w-0">
                    <h3 class="text-xl sm:text-2xl font-bold text-primary mb-3 leading-tight">{{ $course->title }}</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center shrink-0">
                                <i class="fas fa-user text-secondary text-xs"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Instruktur</div>
                                <div class="font-semibold text-gray-700 truncate">{{ $course->instructor }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="w-8 h-8 bg-secondary/20 rounded-lg flex items-center justify-center shrink-0">
                                <i class="fas fa-tag text-secondary text-xs"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Kategori</div>
                                <div class="font-semibold text-gray-700">{{ $course->category }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                                <i class="fas fa-calendar text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Mulai</div>
                                <div class="font-semibold text-gray-700">
                                    {{ \Carbon\Carbon::parse($startInfo['date'])->format('d M Y') }}
                                    <span
                                        class="hidden sm:inline">{{ \Carbon\Carbon::parse($startInfo['time'])->format('H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center lg:items-end text-center lg:text-right shrink-0">
                    <div class="text-3xl sm:text-4xl font-bold text-primary mb-1">{{ $progress }}%</div>
                    <div class="text-sm text-gray-600 font-medium">Progress Pembelajaran</div>
                </div>
            </div>

            <div class="mb-6">
                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden shadow-inner">
                    <div class="bg-primary h-full rounded-full transition-all duration-700"
                        style="width: {{ $progress }}%"></div>
                </div>
            </div>

            @if ($progress == 100)
                <div class="flex flex-col sm:flex-row gap-3">
                    @if ($canEvaluate)
                        <a href="{{ route('user.courses.evaluation', $course->id) }}"
                            class="bg-orange-500 text-white px-6 py-3 rounded-2xl font-semibold hover:bg-orange-600 transition-all duration-300 hover:scale-105 shadow-lg text-center">
                            <i class="fas fa-star mr-2"></i>Isi Evaluasi
                        </a>
                    @endif

                    @if ($canDownloadCertificate)
                        <button type="button"
                            onclick="downloadCertificate('{{ route('certificates.download', $registration->id) }}')"
                            class="bg-green-500 text-white px-6 py-3 rounded-2xl font-semibold hover:bg-green-600 transition-all duration-300 hover:scale-105 shadow-lg text-center">
                            <i class="fas fa-download mr-2"></i>Download Sertifikat
                        </button>
                    @endif

                    @if ($hasEvaluation && !$registration->hasCertificate())
                        <div class="bg-blue-100 text-blue-800 px-6 py-3 rounded-2xl font-semibold text-center">
                            <i class="fas fa-clock mr-2"></i>Sertifikat sedang diproses
                        </div>
                    @endif
                </div>
            @endif

            <div id="certificateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl transform transition-all">
                    <div id="loadingState" class="text-center">
                        <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-4 border-green-500 mb-4">
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Mengunduh Sertifikat</h3>
                        <p class="text-gray-600">Mohon tunggu sebentar...</p>
                    </div>

                    <div id="successState" class="text-center hidden">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                            <i class="fas fa-check text-green-500 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Download Berhasil!</h3>
                        <p class="text-gray-600 mb-6">Sertifikat Anda telah berhasil diunduh</p>
                        <button onclick="closeModal()"
                            class="bg-green-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-600 transition-all duration-300">
                            Tutup
                        </button>
                    </div>

                    <div id="errorState" class="text-center hidden">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                            <i class="fas fa-times text-red-500 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Download Gagal</h3>
                        <p class="text-gray-600 mb-6">Terjadi kesalahan saat mengunduh sertifikat</p>
                        <button onclick="closeModal()"
                            class="bg-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-600 transition-all duration-300">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

        </div>

        @if ($course->description)
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-4 sm:p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle text-primary"></i>
                    </div>
                    <h3 class="text-lg font-bold text-primary">Deskripsi Kursus</h3>
                </div>
                <div class="pl-13">
                    <p class="text-gray-600 leading-relaxed">{{ $course->description }}</p>
                </div>
            </div>
        @endif

        @if ($sessions->count() > 0)
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-4 sm:p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center">
                        <i class="fas fa-list text-primary"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-primary">Sesi Pembelajaran</h3>
                        <p class="text-sm text-gray-600">{{ $attendedSessions }}/{{ $totalSessions }} sesi selesai</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @foreach ($sessions as $index => $session)
                        @php
                            $sessionDate = \Carbon\Carbon::parse($session->date)->format('Y-m-d');
                            $sessionTime = \Carbon\Carbon::parse($session->time)->format('H:i:s');
                            $sessionDateTime = \Carbon\Carbon::parse($sessionDate . ' ' . $sessionTime);

                            $now = \Carbon\Carbon::now();
                            $isSessionStarted = $now->greaterThanOrEqualTo($sessionDateTime);
                            $timeUntilStart = null;

                            if (!$isSessionStarted) {
                                $diff = $now->diff($sessionDateTime);
                                $days = $diff->days;
                                $hours = $diff->h;
                                $minutes = $diff->i;

                                if ($days > 0) {
                                    $timeUntilStart = $days . ' hari ' . $hours . ' jam';
                                } elseif ($hours > 0) {
                                    $timeUntilStart = $hours . ' jam ' . $minutes . ' menit';
                                } else {
                                    $timeUntilStart = $minutes . ' menit';
                                }
                            }
                        @endphp

                        <div
                            class="border border-gray-200 rounded-2xl p-4 hover:shadow-lg transition-all duration-300
            {{ $session->has_attendance ? 'bg-green-50 border-green-200' : '' }}
            {{ !$isSessionStarted ? 'bg-gray-50 border-gray-300 opacity-75' : '' }}">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold
                            {{ $session->has_attendance
                                ? 'bg-green-500 text-white'
                                : (!$isSessionStarted
                                    ? 'bg-gray-400 text-white'
                                    : 'bg-gray-200 text-gray-600') }}">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p
                                                class="font-bold text-sm sm:text-base truncate
                                {{ !$isSessionStarted ? 'text-gray-500' : 'text-primary' }}">
                                                {{ $session->title ?: 'Sesi ' . ($index + 1) }}
                                            </p>
                                        </div>
                                        @if ($session->has_attendance)
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <i class="fas fa-check mr-1"></i>Hadir
                                            </span>
                                        @elseif(!$isSessionStarted)
                                            <span
                                                class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-semibold">
                                                <i class="fas fa-clock mr-1"></i>Belum Dimulai
                                            </span>
                                        @endif
                                    </div>

                                    @if (!$isSessionStarted && $timeUntilStart)
                                        <div class="mb-3 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                                            <div class="flex items-center gap-2 text-amber-700">
                                                <i class="fas fa-hourglass-half text-sm"></i>
                                                <span class="text-sm font-medium">
                                                    Sesi dimulai {{ $timeUntilStart }} dari sekarang
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm mb-3">
                                        <div class="flex items-center gap-3 p-2 bg-white rounded-lg">
                                            <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-calendar text-blue-600 text-xs"></i>
                                            </div>
                                            <span class="text-gray-700 font-medium">
                                                {{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-3 p-2 bg-white rounded-lg">
                                            <div class="w-6 h-6 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-clock text-purple-600 text-xs"></i>
                                            </div>
                                            <span class="text-gray-700 font-medium">
                                                {{ \Carbon\Carbon::parse($session->time)->format('H:i') }}
                                            </span>
                                        </div>

                                        @if ($session->location)
                                            <div class="flex items-center gap-3 p-2 bg-white rounded-lg sm:col-span-2">
                                                <div
                                                    class="w-6 h-6 bg-red-100 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-map-marker-alt text-red-600 text-xs"></i>
                                                </div>
                                                <span class="text-gray-700 font-medium">{{ $session->location }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    @if ($session->attended_at)
                                        <div
                                            class="flex items-center gap-2 text-xs text-green-600 bg-green-50 px-3 py-1 rounded-lg w-fit">
                                            <i class="fas fa-check-circle"></i>
                                            <span>Absen pada
                                                {{ \Carbon\Carbon::parse($session->attended_at)->format('d M Y H:i') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex justify-center sm:justify-end">
                                    @if ($session->can_attend && $isSessionStarted)
                                        <div class="flex items-center space-x-3">
                                            <div
                                                class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                                                <i class="fas fa-question-circle text-yellow-600 text-xl"></i>
                                            </div>
                                            <p class="text-sm text-yellow-700 font-medium">
                                                Tanyakan tutor/admin untuk qr absen
                                            </p>
                                        </div>
                                    @elseif($session->has_attendance)
                                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                        </div>
                                    @elseif(!$isSessionStarted)
                                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center"
                                            title="Sesi belum dimulai">
                                            <i class="fas fa-lock text-gray-400 text-lg"></i>
                                        </div>
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center">
                                            <i class="fas fa-clock text-gray-400 text-lg"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 sm:p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-3xl mx-auto mb-6 flex items-center justify-center">
                    <i class="fas fa-info-circle text-gray-300 text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-600 mb-2">Tidak Ada Sesi Terpisah</h3>
                <p class="text-gray-500">Kursus ini tidak memiliki sesi pembelajaran terpisah</p>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row justify-between gap-4 pt-4">
            <a href="{{ route('user.courses') }}"
                class="bg-gray-100 text-gray-600 px-6 py-3 rounded-2xl font-semibold hover:bg-gray-200 transition-all duration-300 hover:scale-105 text-center">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Riwayat
            </a>

            @if ($registration->status === 'active' && $progress < 100)
                <div class="bg-yellow-100 text-yellow-800 px-6 py-3 rounded-2xl font-semibold text-center">
                    <i class="fas fa-play mr-2"></i>Kursus Sedang Berlangsung
                </div>
            @elseif($progress == 100)
                <div class="bg-green-100 text-green-800 px-6 py-3 rounded-2xl font-semibold text-center">
                    <i class="fas fa-check-circle mr-2"></i>Kursus Selesai
                </div>
            @endif
        </div>
    </div>
    @push('scripts')
        <script>
            function downloadCertificate(url) {
                const modal = document.getElementById('certificateModal');
                const loadingState = document.getElementById('loadingState');
                const successState = document.getElementById('successState');
                const errorState = document.getElementById('errorState');

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                loadingState.classList.remove('hidden');
                successState.classList.add('hidden');
                errorState.classList.add('hidden');

                fetch(url)
                    .then(response => {
                        if (!response.ok) throw new Error('Download failed');
                        return response.blob();
                    })
                    .then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'sertifikat.pdf';
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(url);
                        document.body.removeChild(a);

                        loadingState.classList.add('hidden');
                        successState.classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        loadingState.classList.add('hidden');
                        errorState.classList.remove('hidden');
                    });
            }

            function closeModal() {
                const modal = document.getElementById('certificateModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        </script>
    @endpush
@endsection
