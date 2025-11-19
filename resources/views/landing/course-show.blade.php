@extends('layouts.app')

@section('title', $course->title . ' - ITERA Career Development Center')
@section('meta-description', $course->description ?? 'Pelajari ' . $course->title . ' di ITERA Career Development Center dengan instruktur berpengalaman')

@section('content')
    <div class="min-h-screen bg-[var(--accent-light)]" x-data="{
        showRegisterModal: false,
        activeTab: 'overview',
        isBookmarked: false,
        showFullDescription: false
    }">
        <div class="bg-white relative overflow-hidden pt-20 sm:pt-24">
            <div class="absolute top-0 right-0 w-64 sm:w-96 h-64 sm:h-96 bg-[var(--accent-light)] rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-48 sm:w-72 h-48 sm:h-72 bg-[var(--accent)] rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl opacity-40"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-12">
                <nav class="flex items-center space-x-2 text-[var(--text-muted)] text-xs sm:text-sm mb-4 sm:mb-6">
                    <a href="{{ route('beranda') }}" class="hover:text-[var(--primary)] transition duration-300">Beranda</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <a href="{{ route('courses.available') }}" class="hover:text-[var(--primary)] transition duration-300">Kursus</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-[var(--primary)] font-medium">{{ $course->category }}</span>
                </nav>

                <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">
                    <div class="lg:col-span-2">
                        <div class="mb-6">
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-4 sm:mb-6">
                                <span class="bg-[var(--accent-light)] px-3 sm:px-4 py-1.5 sm:py-2 rounded-full text-[var(--primary)] text-xs sm:text-sm font-bold border border-[var(--accent-dark)]">
                                    {{ $course->category }}
                                </span>
                            </div>

                            <h2 class="text-2xl sm:text-3xl lg:text-5xl font-bold text-[var(--text-dark)] mb-3 sm:mb-4 lg:mb-6 leading-tight">
                                {{ $course->title }}
                            </h2>

                            <p class="text-sm sm:text-base lg:text-lg text-[var(--text-muted)] mb-6 sm:mb-8 leading-relaxed">
                                {{ $course->description }}
                            </p>

                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                <div class="text-center p-3 sm:p-4 lg:p-6 bg-white rounded-xl border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300">
                                    <i class="fas fa-clock text-xl sm:text-2xl lg:text-3xl text-[var(--primary)] mb-2"></i>
                                    <div class="text-[var(--text-dark)] font-bold text-sm sm:text-base">{{ $course->duration }}</div>
                                    <div class="text-[var(--text-muted)] text-xs">Durasi</div>
                                </div>
                                <div class="text-center p-3 sm:p-4 lg:p-6 bg-white rounded-xl border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300">
                                    <i class="fas fa-users text-xl sm:text-2xl lg:text-3xl text-[var(--primary)] mb-2"></i>
                                    <div class="text-[var(--text-dark)] font-bold text-sm sm:text-base">{{ $course->registrations->count() }}/{{ $course->quota }}</div>
                                    <div class="text-[var(--text-muted)] text-xs">Peserta</div>
                                </div>
                                <div class="text-center p-3 sm:p-4 lg:p-6 bg-white rounded-xl border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300">
                                    <i class="fas fa-certificate text-xl sm:text-2xl lg:text-3xl text-[var(--primary)] mb-2"></i>
                                    <div class="text-[var(--text-dark)] font-bold text-sm sm:text-base">Profesional</div>
                                    <div class="text-[var(--text-muted)] text-xs">Instruktur</div>
                                </div>
                                @if ($course->relationLoaded('sessions') && $course->sessions->count() > 0)
                                    <div class="text-center p-3 sm:p-4 lg:p-6 bg-white rounded-xl border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300">
                                        <i class="fas fa-calendar text-xl sm:text-2xl lg:text-3xl text-[var(--primary)] mb-2"></i>
                                        <div class="text-[var(--text-dark)] font-bold text-sm sm:text-base">{{ $course->sessions->count() }}</div>
                                        <div class="text-[var(--text-muted)] text-xs">Sesi</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-lg border border-[var(--accent-dark)] p-4 sm:p-6 lg:p-8 sticky top-4 sm:top-8">
                            <div class="text-center mb-4 sm:mb-6">
                                @if (!empty($course->profile_instructor) && Storage::disk('public')->exists($course->profile_instructor))
                                    <img src="{{ asset('storage/' . $course->profile_instructor) }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover mx-auto mb-3 border-2 border-[var(--accent)]" alt="Instructor Photo">
                                @else
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-[var(--primary)] rounded-full flex items-center justify-center mx-auto mb-3 text-lg sm:text-2xl text-white font-bold">
                                        {{ strtoupper(substr($course->instructor, 0, 1)) }}
                                    </div>
                                @endif

                                <h3 class="text-base sm:text-lg font-bold text-[var(--primary)] mb-1">Instruktur</h3>
                                <p class="text-[var(--text-muted)] text-sm sm:text-base">{{ $course->instructor }}</p>
                            </div>

                            <div class="space-y-3 sm:space-y-4">
                                @php
                                    $isFull = $course->registrations->count() >= $course->quota;
                                    $isDeadlinePassed = \Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($course->registration_deadline));
                                @endphp

                                @if ($isFull || $isDeadlinePassed)
                                    <button disabled class="w-full bg-gray-400 text-white py-3 sm:py-4 px-4 rounded-xl font-bold text-sm sm:text-base cursor-not-allowed flex items-center justify-center">
                                        <i class="fas fa-lock mr-2"></i>
                                        Pendaftaran Ditutup
                                    </button>
                                @else
                                    <a href="{{ route('courses.register.form', $course->id) }}" class="w-full bg-[var(--primary)] text-white py-3 sm:py-4 px-4 rounded-xl font-bold text-sm sm:text-base hover:bg-[var(--primary-dark)] hover:shadow-xl transition-all duration-300 flex items-center justify-center">
                                        <i class="fas fa-rocket mr-2"></i>
                                        Daftar Sekarang
                                    </a>
                                @endif
                            </div>

                            @php
                                $date = $course->date ?? $course->sessions->first()?->date;
                                $time = $course->time ?? $course->sessions->first()?->time;
                                $location = $course->location ?? $course->sessions->first()?->location;
                            @endphp

                            @if ($date || $time || $location)
                                <div class="mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-[var(--accent)]">
                                    @if ($date)
                                        <div class="flex items-center text-[var(--text-muted)] mb-2 text-xs sm:text-sm">
                                            <i class="fas fa-calendar-alt mr-2 sm:mr-3 text-[var(--primary)]"></i>
                                            <span>{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                                        </div>
                                    @endif

                                    @if ($time)
                                        <div class="flex items-center text-[var(--text-muted)] mb-2 text-xs sm:text-sm">
                                            <i class="fas fa-clock mr-2 sm:mr-3 text-[var(--primary)]"></i>
                                            <span>{{ \Carbon\Carbon::parse($time)->format('H:i') }}</span>
                                        </div>
                                    @endif

                                    @if ($location)
                                        <div class="flex items-center text-[var(--text-muted)] text-xs sm:text-sm">
                                            <i class="fas fa-map-marker-alt mr-2 sm:mr-3 text-[var(--primary)]"></i>
                                            <span>{{ $location }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-12">
            <div class="grid lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-md border border-[var(--accent-dark)] p-2 mb-4 sm:mb-6">
                        <div class="flex flex-wrap gap-1 sm:gap-2">
                            <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'bg-[var(--primary)] text-white shadow-md' : 'text-[var(--text-muted)] hover:text-[var(--primary)] hover:bg-[var(--accent-light)]'" class="px-3 sm:px-6 lg:px-8 py-2 sm:py-3 rounded-xl font-medium transition-all duration-300 text-xs sm:text-sm lg:text-base">
                                Deskripsi Kegiatan
                            </button>
                            <button @click="activeTab = 'sessions'" :class="activeTab === 'sessions' ? 'bg-[var(--primary)] text-white shadow-md' : 'text-[var(--text-muted)] hover:text-[var(--primary)] hover:bg-[var(--accent-light)]'" class="px-3 sm:px-6 lg:px-8 py-2 sm:py-3 rounded-xl font-medium transition-all duration-300 text-xs sm:text-sm lg:text-base">
                                Jadwal Sesi
                            </button>
                            <button @click="activeTab = 'syarat'" :class="activeTab === 'syarat' ? 'bg-[var(--primary)] text-white shadow-md' : 'text-[var(--text-muted)] hover:text-[var(--primary)] hover:bg-[var(--accent-light)]'" class="px-3 sm:px-6 lg:px-8 py-2 sm:py-3 rounded-xl font-medium transition-all duration-300 text-xs sm:text-sm lg:text-base">
                                Persyaratan Khusus
                            </button>
                        </div>
                    </div>

                    <div x-show="activeTab === 'overview'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                        <div class="bg-white rounded-2xl shadow-lg border border-[var(--accent-dark)] p-4 sm:p-6 lg:p-10">
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[var(--primary)] mb-4 sm:mb-6">Tentang Kursus Ini</h3>

                            <div class="prose prose-lg max-w-none">
                                <div :class="showFullDescription ? '' : 'line-clamp-6'">
                                    <p class="text-[var(--text-muted)] leading-relaxed text-sm sm:text-base">
                                        {{ $course->description }}
                                    </p>
                                </div>

                                <button @click="showFullDescription = !showFullDescription" class="mt-3 sm:mt-4 text-[var(--secondary)] hover:text-[var(--primary)] font-semibold transition-colors duration-300 flex items-center text-xs sm:text-sm">
                                    <span x-text="showFullDescription ? 'Tampilkan Lebih Sedikit' : 'Baca Selengkapnya'"></span>
                                    <i :class="showFullDescription ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ml-2"></i>
                                </button>
                            </div>

                            <div class="mt-6 sm:mt-8 lg:mt-12 pt-4 sm:pt-6 lg:pt-8 border-t border-[var(--accent)]">
                                <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-[var(--primary)] mb-4 sm:mb-6">Informasi Instruktur</h3>
                                <div class="flex items-center space-x-3 sm:space-x-4 lg:space-x-6 p-3 sm:p-4 lg:p-6 bg-[var(--accent-light)] rounded-xl border border-[var(--accent-dark)]">
                                    @if (!empty($course->profile_instructor) && Storage::disk('public')->exists($course->profile_instructor))
                                        <img src="{{ asset('storage/' . $course->profile_instructor) }}" class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 rounded-full object-cover border-2 border-[var(--accent)]" alt="Instructor Photo">
                                    @else
                                        <div class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-[var(--primary)] rounded-full flex items-center justify-center text-base sm:text-xl lg:text-2xl text-white font-bold">
                                            {{ substr($course->instructor, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-base sm:text-lg lg:text-xl font-bold text-[var(--text-dark)]">{{ $course->instructor }}</h3>
                                        <p class="text-[var(--text-muted)] text-xs sm:text-sm lg:text-base">Instruktur {{ $course->title }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'sessions'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                        <div class="bg-white rounded-2xl shadow-lg border border-[var(--accent-dark)] p-4 sm:p-6 lg:p-10">
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[var(--primary)] mb-4 sm:mb-6">Jadwal Sesi Pembelajaran</h3>

                            @if ($course->sessions->count() > 0)
                                <div class="space-y-3 sm:space-y-4 lg:space-y-6">
                                    @foreach ($course->sessions as $index => $session)
                                        <div class="group bg-[var(--accent-light)] border border-[var(--accent-dark)] rounded-xl p-3 sm:p-4 lg:p-6 hover:shadow-lg hover:border-[var(--primary-light)] transition-all duration-300">
                                            <div class="flex items-start justify-between mb-2 sm:mb-3">
                                                <div class="flex items-start space-x-2 sm:space-x-3 lg:space-x-4 flex-1">
                                                    <div class="w-7 h-7 sm:w-9 sm:h-9 lg:w-12 lg:h-12 bg-[var(--primary)] text-white rounded-full flex items-center justify-center font-bold text-xs sm:text-sm lg:text-base flex-shrink-0">
                                                        {{ $index + 1 }}
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <h3 class="text-sm sm:text-base lg:text-lg font-bold text-[var(--text-dark)] group-hover:text-[var(--primary)] transition-colors mb-1 sm:mb-2">{{ $session->title }}</h3>
                                                        <div class="space-y-1 text-xs sm:text-sm text-[var(--text-muted)]">
                                                            <div class="flex items-center">
                                                                <i class="fas fa-calendar-alt mr-2 text-[var(--primary)] text-xs"></i>
                                                                <span>{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</span>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <i class="fas fa-clock mr-2 text-[var(--primary)] text-xs"></i>
                                                                <span>{{ \Carbon\Carbon::parse($session->time)->format('H:i') }}</span>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <i class="fas fa-map-marker-alt mr-2 text-[var(--primary)] text-xs"></i>
                                                                <span>{{ $session->location }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($session->keterangan)
                                                <div class="bg-white rounded-lg p-2 sm:p-3 lg:p-4 mt-2 sm:mt-3 border border-[var(--accent)]">
                                                    <p class="text-[var(--text-muted)] text-xs sm:text-sm">{{ $session->keterangan }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 sm:py-12">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24 bg-[var(--accent)] rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-calendar-times text-[var(--primary)] text-2xl sm:text-3xl"></i>
                                    </div>
                                    <h3 class="text-base sm:text-lg lg:text-xl font-bold text-[var(--text-dark)] mb-2">Belum Ada Sesi Terjadwal</h3>
                                    <p class="text-[var(--text-muted)] text-xs sm:text-sm">Jadwal sesi akan diumumkan segera</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div x-show="activeTab === 'syarat'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                        <div class="bg-white rounded-2xl shadow-lg border border-[var(--accent-dark)] p-4 sm:p-6 lg:p-10">
                            <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[var(--primary)] mb-4 sm:mb-6">Catatan</h3>
                            <div class="prose prose-lg max-w-none">
                                <p class="text-[var(--text-muted)] leading-relaxed text-sm sm:text-base">
                                    {{ !empty($course->requirements) ? $course->requirements : 'Tidak Ada Persyaratan Khusus' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="space-y-4 sm:space-y-6">
                        <div class="bg-white rounded-2xl shadow-lg border border-[var(--accent-dark)] p-4 sm:p-6">
                            <h3 class="font-bold text-[var(--text-dark)] mb-3 sm:mb-4 flex items-center text-sm sm:text-base lg:text-lg">
                                <i class="fas fa-info-circle mr-2 text-[var(--primary)]"></i>
                                Detail Kursus
                            </h3>
                            <div class="space-y-2 sm:space-y-3">
                                <div class="flex justify-between items-center py-2 border-b border-[var(--accent)]">
                                    <span class="text-[var(--text-muted)] text-xs sm:text-sm">Kategori:</span>
                                    <span class="bg-[var(--accent-light)] text-[var(--primary)] px-2 py-1 rounded-lg text-xs font-semibold border border-[var(--accent-dark)]">
                                        {{ $course->category }}
                                    </span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-[var(--accent)]">
                                    <span class="text-[var(--text-muted)] text-xs sm:text-sm">Durasi:</span>
                                    <span class="bg-[var(--accent-light)] text-[var(--primary)] px-2 py-1 rounded-lg text-xs font-semibold border border-[var(--accent-dark)]">{{ $course->duration }}</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-[var(--accent)]">
                                    <span class="text-[var(--text-muted)] text-xs sm:text-sm">Kuota:</span>
                                    <span class="font-semibold text-xs sm:text-sm text-[var(--text-dark)]">{{ $course->quota }} orang</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-[var(--accent)]">
                                    <span class="text-[var(--text-muted)] text-xs sm:text-sm">Terdaftar:</span>
                                    <span class="font-semibold text-[var(--primary)] text-xs sm:text-sm">
                                        {{ $course->registrations->count() }} orang
                                    </span>
                                </div>

                                <div class="py-2 border-b border-[var(--accent)]">
                                    <span class="block text-[var(--text-muted)] text-xs sm:text-sm mb-1">Batas Pendaftaran:</span>
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-calendar-alt text-[var(--primary)] text-xs"></i>
                                        <span class="font-semibold text-[var(--primary)] text-xs sm:text-sm">
                                            {{ \Carbon\Carbon::parse($course->registration_deadline)->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[var(--primary)] rounded-2xl p-4 sm:p-6 text-white shadow-lg">
                            <h3 class="font-bold mb-3 sm:mb-4 text-base sm:text-lg">Tingkat Ketersediaan</h3>
                            <div class="space-y-2 sm:space-y-3">
                                @php
                                    $availability = ($course->registrations->count() / $course->quota) * 100;
                                @endphp

                                <div class="flex items-center justify-between">
                                    <span class="text-white/90 text-xs sm:text-sm">Sisa Slot:</span>
                                    <span class="font-bold text-base sm:text-lg">{{ $course->quota - $course->registrations->count() }}</span>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-2 sm:h-3">
                                    <div class="bg-white h-2 sm:h-3 rounded-full transition-all duration-500" style="width: {{ $availability }}%"></div>
                                </div>
                                <div class="text-center">
                                    <span class="text-white/90 text-xs sm:text-sm">{{ round($availability) }}% terisi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection