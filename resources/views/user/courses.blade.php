@extends('layouts.dashboard')

@section('page-title', 'Riwayat Kursus')
@section('page-description', 'Daftar kursus yang pernah Anda ikuti')

@section('dashboard-content')
    <div class="space-y-4 sm:space-y-6 px-2 sm:px-0">
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-lg border-2 border-primary/10 p-4 sm:p-6 sticky top-4 z-10">
            <form method="GET" class="space-y-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 sm:left-4 top-1/2 transform -translate-y-1/2 text-primary/60 text-sm sm:text-base"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul kursus atau instruktur..."
                        class="w-full pl-9 sm:pl-12 pr-4 py-3 sm:py-3.5 bg-accent-light/30 border-2 border-primary/20 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary placeholder-gray-500 text-gray-800 font-medium transition-all duration-300 text-sm sm:text-base">
                </div>

                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <button type="submit" name="status" value="all"
                        class="px-4 sm:px-5 py-2 sm:py-2.5 {{ !request('status') || request('status') == 'all' ? 'bg-primary text-white shadow-md shadow-primary/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold hover:scale-105 transition-all duration-300">
                        <i class="fas fa-list mr-1.5"></i>Semua
                    </button>
                    <button type="submit" name="status" value="aktif"
                        class="px-4 sm:px-5 py-2 sm:py-2.5 {{ request('status') == 'aktif' ? 'bg-primary text-white shadow-md shadow-primary/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold hover:scale-105 transition-all duration-300">
                        <i class="fas fa-play-circle mr-1.5"></i>Aktif
                    </button>
                    <button type="submit" name="status" value="selesai"
                        class="px-4 sm:px-5 py-2 sm:py-2.5 {{ request('status') == 'selesai' ? 'bg-primary text-white shadow-md shadow-primary/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold hover:scale-105 transition-all duration-300">
                        <i class="fas fa-check-circle mr-1.5"></i>Selesai
                    </button>
                    @if (request('search') || request('status'))
                        <a href="{{ route('user.courses') }}"
                            class="px-3 sm:px-4 py-2 sm:py-2.5 bg-red-50 text-red-600 border-2 border-red-200 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold hover:bg-red-100 hover:scale-105 transition-all duration-300">
                            <i class="fas fa-times mr-1"></i>Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="space-y-4 sm:space-y-5">
            @forelse ($courses as $course)
                <div class="bg-white rounded-2xl sm:rounded-3xl shadow-lg hover:shadow-xl transition-all duration-500 overflow-hidden border-2 border-primary/10 hover:border-primary/30 transform hover:-translate-y-1">

                    <div class="relative bg-gradient-to-br from-primary/90 to-secondary/90 p-4 sm:p-5">
                        <div class="absolute top-0 right-0 w-32 sm:w-40 h-32 sm:h-40 bg-white/5 rounded-full -mr-16 sm:-mr-20 -mt-16 sm:-mt-20"></div>
                        <div class="absolute bottom-0 left-0 w-24 sm:w-32 h-24 sm:h-32 bg-white/5 rounded-full -ml-12 sm:-ml-16 -mb-12 sm:-mb-16"></div>
                        
                        <div class="relative">
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <h3 class="text-white font-bold text-base sm:text-lg lg:text-xl leading-tight flex-1">
                                    {{ $course->title }}
                                </h3>
                                @if ($course->progress == 100)
                                    <span class="bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-lg text-xs font-semibold border border-white/30 flex-shrink-0">
                                        <i class="fas fa-trophy mr-1"></i>Progress Tuntas
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-3 sm:gap-4 text-white/90 text-xs sm:text-sm">
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-user"></i>
                                    <span class="font-medium">{{ $course->instructor }}</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-tag"></i>
                                    <span class="font-medium">{{ $course->category }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 lg:p-6">

                        <div class="bg-accent-light/50 rounded-xl sm:rounded-2xl p-3 sm:p-4 mb-4 border border-primary/10">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5 sm:gap-3">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                        <i class="fas fa-chart-line text-primary text-lg sm:text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs sm:text-sm text-gray-600 font-medium">Progress Belajar</div>
                                        <div class="text-xl sm:text-2xl font-bold text-primary">{{ $course->progress }}%</div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-1.5">
                                    @if ($course->total_sessions == 0)
                                        <span class="flex items-center gap-1.5 bg-amber-100 text-amber-700 px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold border border-amber-200">
                                            <i class="fas fa-lightbulb"></i>
                                            <span>Single Class</span>
                                        </span>
                                    @endif
                                    @if ($course->total_sessions > 0)
                                        <span class="flex items-center gap-1.5 bg-blue-100 text-blue-700 px-2.5 sm:px-3 py-1 rounded-lg text-xs font-semibold border border-blue-200">
                                            <i class="fas fa-calendar-check"></i>
                                            <span>{{ $course->attended_sessions }}/{{ $course->total_sessions }} Sesi</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="w-full bg-white rounded-full h-2.5 sm:h-3 shadow-inner">
                                <div class="bg-primary h-full rounded-full transition-all duration-500 relative overflow-hidden"
                                    style="width: {{ $course->progress }}%">
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-shimmer"></div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-5">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100/50 rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-blue-200/50">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 sm:w-7 sm:h-7 bg-blue-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-calendar text-white text-xs"></i>
                                    </div>
                                    <span class="text-xs sm:text-sm text-blue-700 font-semibold">Mulai</span>
                                </div>
                                <div class="text-sm sm:text-base font-bold text-gray-800 leading-tight">
                                    {{ $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('d M Y') : '-' }}
                                </div>
                                @if ($course->start_time)
                                    <div class="text-xs text-gray-600 mt-1 flex items-center gap-1">
                                        <i class="fas fa-clock text-blue-500"></i>
                                        {{ \Carbon\Carbon::parse($course->start_time)->format('H:i') }} WIB
                                    </div>
                                @endif
                            </div>

                            <div class="bg-gradient-to-br from-green-50 to-green-100/50 rounded-xl sm:rounded-2xl p-3 sm:p-4 border border-green-200/50">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 sm:w-7 sm:h-7 bg-green-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-check-circle text-white text-xs"></i>
                                    </div>
                                    <span class="text-xs sm:text-sm text-green-700 font-semibold">Terdaftar</span>
                                </div>
                                <div class="text-sm sm:text-base font-bold text-gray-800 leading-tight">
                                    {{ \Carbon\Carbon::parse($course->registration_date)->format('d M Y') }}
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('user.courses-show', $course->id) }}"
                            class="block w-full bg-primary hover:bg-primary-dark text-white text-center py-3 sm:py-3.5 rounded-xl sm:rounded-2xl text-sm sm:text-base font-semibold transition-all duration-300 shadow-md shadow-primary/30 hover:shadow-lg hover:shadow-primary/40">
                            <i class="fas fa-arrow-right mr-2"></i>Lihat Detail Kursus
                        </a>

                    </div>
                </div>
            @empty
                <div class="bg-gradient-to-br from-accent-light/30 to-white rounded-2xl sm:rounded-3xl p-8 sm:p-10 lg:p-12 text-center border-2 border-dashed border-primary/30">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 bg-primary/10 rounded-full mx-auto mb-4 sm:mb-5 flex items-center justify-center border-2 border-primary/20">
                        <i class="fas fa-graduation-cap text-primary text-3xl sm:text-4xl"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800 mb-2 sm:mb-3">
                        @if (request('search') || request('status'))
                            Pencarian Tidak Ditemukan
                        @else
                            Belum Ada Kursus
                        @endif
                    </h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-6 sm:mb-8 max-w-md mx-auto px-4">
                        @if (request('search') || request('status'))
                            Kami tidak menemukan kursus yang sesuai dengan kriteria pencarian Anda. Coba kata kunci lain atau hapus filter.
                        @else
                            Anda belum mendaftar kursus apapun. Mari mulai perjalanan pembelajaran Anda sekarang!
                        @endif
                    </p>
                    @if (!request('search') && !request('status'))
                        <a href="{{ route('courses.available') }}"
                            class="inline-flex items-center gap-2 px-5 sm:px-6 py-3 sm:py-3.5 bg-primary hover:bg-primary-dark text-white rounded-xl sm:rounded-2xl text-sm sm:text-base font-semibold hover:shadow-lg hover:shadow-primary/30 transition-all duration-300 hover:scale-105">
                            <i class="fas fa-rocket"></i>
                            <span>Mulai Belajar Sekarang</span>
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        @if($courses->hasPages())
            <div class="mt-8 sm:mt-10 lg:mt-12">
                {{ $courses->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection