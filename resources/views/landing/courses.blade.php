@extends('layouts.app')

@section('title', 'Semua Kursus - ITERA Career Development Center')

@section('content')
    <div x-data="{
        searchTerm: '{{ request('search') }}',
        sortOrder: '{{ request('sort', 'latest') }}',
        selectedCategory: '{{ request('category') }}',
        showFilters: false
    }" class="min-h-screen bg-gradient-to-b from-accent-light/30 to-white">

        <div class="pt-16">
            <section class="relative py-12 sm:py-16 lg:py-20 bg-white">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-accent-light/40 to-secondary-light/20"></div>
                
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-8 sm:mb-10 lg:mb-12">
                        <h2 class="text-2xl sm:text-3xl lg:text-5xl font-bold text-gray-900 mb-3 sm:mb-4">
                            Katalog Kursus Kami
                        </h2>
                        <p class="text-sm sm:text-base lg:text-lg text-gray-600 max-w-3xl mx-auto px-4">
                            Temukan program pelatihan terbaik untuk mengembangkan skill profesional dan mempercepat karier Anda
                        </p>
                    </div>

                    <div class="max-w-4xl mx-auto bg-white rounded-2xl sm:rounded-3xl shadow-xl border border-primary/10 p-4 sm:p-6 lg:p-8">
                        <form method="GET" action="{{ route('courses.available') }}" class="space-y-4 sm:space-y-5">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 sm:pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-primary/60 text-sm sm:text-base"></i>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari kursus atau instruktur..."
                                    class="w-full pl-9 sm:pl-12 pr-4 py-2.5 sm:py-3 lg:py-3.5 bg-accent-light/30 border-2 border-primary/20 rounded-xl sm:rounded-2xl text-gray-800 text-sm sm:text-base placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                <select name="sort"
                                    class="w-full px-3 sm:px-4 py-2.5 sm:py-3 lg:py-3.5 bg-white border-2 border-primary/20 rounded-xl sm:rounded-2xl text-gray-800 text-sm sm:text-base focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                                    <option value="">Urutkan Berdasarkan</option>
                                    <option value="a-z" {{ request('sort') === 'a-z' ? 'selected' : '' }}>A-Z</option>
                                    <option value="z-a" {{ request('sort') === 'z-a' ? 'selected' : '' }}>Z-A</option>
                                </select>

                                <select name="category"
                                    class="w-full px-3 sm:px-4 py-2.5 sm:py-3 lg:py-3.5 bg-white border-2 border-primary/20 rounded-xl sm:rounded-2xl text-gray-800 text-sm sm:text-base focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all appearance-none cursor-pointer">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}" @selected(request('category') === $category)>
                                            {{ ucfirst($category) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex gap-3">
                                <button type="submit"
                                    class="flex-1 bg-primary text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl text-sm sm:text-base font-semibold hover:bg-primary-dark transition-all duration-300 hover:shadow-lg hover:shadow-primary/30">
                                    <i class="fas fa-search mr-2"></i>Cari Kursus
                                </button>
                                <a href="{{ route('courses.available') }}"
                                    class="px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-100 border-2 border-gray-200 rounded-xl sm:rounded-2xl text-gray-700 hover:bg-gray-200 transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-times text-sm sm:text-base"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <section class="py-8 sm:py-12 lg:py-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8 gap-3">
                        <div>
                            <p class="text-sm sm:text-base text-gray-600 font-medium">
                                Menampilkan <span class="text-primary font-bold">{{ $courses->count() }}</span> dari <span class="text-primary font-bold">{{ $courses->total() }}</span> kursus
                            </p>
                            @if (request()->hasAny(['search', 'category', 'level']))
                                <div class="flex flex-wrap gap-2 mt-2 sm:mt-3">
                                    @if (request('search'))
                                        <span class="bg-primary/10 text-primary border border-primary/30 px-3 py-1 rounded-full text-xs sm:text-sm font-medium">
                                            <i class="fas fa-search mr-1"></i>"{{ request('search') }}"
                                        </span>
                                    @endif
                                    @if (request('category'))
                                        <span class="bg-secondary/10 text-secondary-dark border border-secondary/30 px-3 py-1 rounded-full text-xs sm:text-sm font-medium">
                                            <i class="fas fa-tag mr-1"></i>{{ ucfirst(request('category')) }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($courses->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                            @foreach ($courses as $course)
                                <div class="group bg-white rounded-2xl sm:rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 border-2 border-primary/10 overflow-hidden transform hover:-translate-y-2">
                                    <div class="h-44 sm:h-48 lg:h-56 relative overflow-hidden bg-gradient-to-br from-primary/10 to-secondary/10">
                                        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/70 via-gray-900/20 to-transparent"></div>

                                        <div class="absolute top-3 sm:top-4 left-3 sm:left-4">
                                            @php
                                                $remaining = $course->quota - $course->registrations_count;
                                                $percentage = $course->quota > 0 ? ($remaining / $course->quota) * 100 : 0;
                                            @endphp

                                            @if ($percentage > 50)
                                                <span class="bg-green-500 text-white px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                                    <i class="fas fa-check-circle mr-1"></i>{{ $remaining }} Slot
                                                </span>
                                            @elseif($percentage > 20)
                                                <span class="bg-amber-500 text-white px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $remaining }} Slot
                                                </span>
                                            @elseif($remaining > 0)
                                                <span class="bg-red-500 text-white px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold shadow-lg animate-pulse">
                                                    <i class="fas fa-fire mr-1"></i>{{ $remaining }} Slot
                                                </span>
                                            @else
                                                <span class="bg-gray-600 text-white px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                                    <i class="fas fa-times-circle mr-1"></i>Penuh
                                                </span>
                                            @endif
                                        </div>

                                        <div class="absolute bottom-3 sm:bottom-4 left-3 sm:left-4 right-3 sm:right-4">
                                            <div class="bg-white/95 backdrop-blur-sm px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-lg text-gray-800 text-xs sm:text-sm font-medium flex items-center gap-1.5">
                                                <i class="fas fa-calendar-alt text-primary text-xs"></i>
                                                <span class="truncate">Daftar: {{ \Carbon\Carbon::parse($course->registration_deadline)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-4 sm:p-5 lg:p-6">
                                        <div class="flex items-center justify-between mb-3 sm:mb-4">
                                            @if ($course->category)
                                                <span class="bg-primary/10 text-primary px-2.5 sm:px-3 py-1 rounded-lg text-xs sm:text-sm font-semibold border border-primary/20">
                                                    {{ ucfirst($course->category) }}
                                                </span>
                                            @endif

                                            <div class="text-right">
                                                @php
                                                    $courseDate = $course->date ?? $course->sessions->first()?->date;
                                                    $courseTime = $course->time ?? $course->sessions->first()?->time;
                                                @endphp

                                                @if ($courseDate)
                                                    <div class="text-gray-600 text-xs font-medium">
                                                        <i class="fas fa-calendar text-primary/70 mr-1"></i>{{ \Carbon\Carbon::parse($courseDate)->format('d M Y') }}
                                                    </div>
                                                @endif
                                                @if ($courseTime)
                                                    <div class="text-gray-500 text-xs mt-0.5">
                                                        <i class="fas fa-clock text-primary/70 mr-1"></i>{{ \Carbon\Carbon::parse($courseTime)->format('H:i') }} WIB
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <h3 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900 line-clamp-2 min-h-[2.5rem] sm:min-h-[3rem] mb-2 sm:mb-3 group-hover:text-primary transition-colors">
                                            {{ $course->title }}
                                        </h3>

                                        <p class="text-gray-600 mb-3 sm:mb-4 text-xs sm:text-sm leading-relaxed line-clamp-2 min-h-[2rem] sm:min-h-[2.5rem]">
                                            {{ Str::limit($course->description, 100) }}
                                        </p>

                                        <div class="space-y-2 sm:space-y-2.5 mb-3 sm:mb-4">
                                            <div class="flex items-center gap-2 sm:gap-3">
                                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full overflow-hidden flex-shrink-0 bg-primary/10 border-2 border-primary/20">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/1946/1946429.png"
                                                        alt="{{ $course->instructor }}" class="w-full h-full object-cover">
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-xs sm:text-sm text-gray-800 truncate">
                                                        {{ $course->instructor }}
                                                    </div>
                                                    @if ($course->instructor_bio)
                                                        <div class="text-xs text-gray-500 truncate">
                                                            {{ Str::limit($course->instructor_bio, 30) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            @php
                                                $location = $course->location ?? $course->sessions->first()?->location;
                                            @endphp

                                            @if ($location)
                                                <div class="flex items-center gap-2 text-xs sm:text-sm">
                                                    <div class="w-6 h-6 sm:w-7 sm:h-7 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-map-marker-alt text-primary text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-600 truncate">{{ $location }}</span>
                                                </div>
                                            @endif

                                            <div class="flex items-center gap-2 text-xs sm:text-sm">
                                                <div class="w-6 h-6 sm:w-7 sm:h-7 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <i class="fas fa-users text-primary text-xs"></i>
                                                </div>
                                                <span class="text-gray-600 font-medium">{{ $course->registrations_count }}/{{ $course->quota }}</span>
                                                <div class="flex-1 bg-gray-200 rounded-full h-1.5 sm:h-2 ml-1">
                                                    <div class="bg-primary h-1.5 sm:h-2 rounded-full transition-all duration-500"
                                                        style="width: {{ $course->quota > 0 ? ($course->registrations_count / $course->quota) * 100 : 0 }}%">
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($course->sessions_count > 0)
                                                <div class="flex items-center gap-2 text-xs sm:text-sm">
                                                    <div class="w-6 h-6 sm:w-7 sm:h-7 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <i class="fas fa-list text-primary text-xs"></i>
                                                    </div>
                                                    <span class="text-gray-600">{{ $course->sessions_count }} Sesi Pembelajaran</span>
                                                </div>
                                            @endif
                                        </div>

                                        @if ($course->tags && count($course->tags) > 0)
                                            <div class="flex flex-wrap gap-1.5 mb-3 sm:mb-4">
                                                @foreach (array_slice($course->tags, 0, 3) as $tag)
                                                    <span class="bg-accent-light text-primary px-2 py-0.5 rounded-md text-xs font-medium border border-primary/10">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                                @if (count($course->tags) > 3)
                                                    <span class="bg-accent-light text-primary px-2 py-0.5 rounded-md text-xs font-medium border border-primary/10">
                                                        +{{ count($course->tags) - 3 }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="flex items-center justify-between pt-3 sm:pt-4 border-t-2 border-gray-100">
                                            <div class="flex flex-col">
                                                @if ($course->price > 0)
                                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                                        @if ($course->hasDiscount())
                                                            <span class="text-base sm:text-lg lg:text-xl font-bold text-green-600">
                                                                Rp {{ number_format($course->effective_price, 0, ',', '.') }}
                                                            </span>
                                                            <span class="text-xs sm:text-sm text-gray-500 line-through">
                                                                Rp {{ number_format($course->price, 0, ',', '.') }}
                                                            </span>
                                                        @else
                                                            <span class="text-base sm:text-lg lg:text-xl font-bold text-gray-900">
                                                                Rp {{ number_format($course->price, 0, ',', '.') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-base sm:text-lg lg:text-xl font-bold text-green-600">GRATIS</span>
                                                @endif
                                            </div>

                                            <div class="flex flex-col gap-2">
                                                @if ($remaining > 0)
                                                    <a href="{{ route('courses-show.landing', $course->id) }}"
                                                        class="bg-primary text-white px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold hover:bg-primary-dark hover:shadow-lg hover:shadow-primary/30 transition-all duration-300 hover:scale-105 whitespace-nowrap text-center">
                                                        Lihat Detail
                                                    </a>
                                                @else
                                                    <button disabled
                                                        class="bg-gray-400 text-white px-3 sm:px-4 lg:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold cursor-not-allowed">
                                                        Kursus Penuh
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 sm:mt-10 lg:mt-12">
                            {{ $courses->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 sm:py-16 lg:py-20">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-accent-light border-2 border-primary/20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6">
                                <i class="fas fa-search text-primary text-2xl sm:text-3xl"></i>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2 sm:mb-3">Kursus Tidak Ditemukan</h3>
                            <p class="text-sm sm:text-base text-gray-600 mb-6 sm:mb-8 max-w-md mx-auto px-4">
                                @if (request()->hasAny(['search', 'category', 'level']))
                                    Tidak ada kursus yang sesuai dengan kriteria pencarian Anda. Coba kata kunci lain atau hapus filter.
                                @else
                                    Belum ada kursus yang tersedia saat ini. Silakan periksa kembali nanti.
                                @endif
                            </p>
                            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center px-4">
                                @if (request()->hasAny(['search', 'category', 'level']))
                                    <a href="{{ route('courses.available') }}"
                                        class="bg-primary text-white px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl text-sm sm:text-base font-semibold hover:bg-primary-dark transition-all duration-300 hover:shadow-lg hover:shadow-primary/30">
                                        <i class="fas fa-list mr-2"></i>Lihat Semua Kursus
                                    </a>
                                @endif
                                <a href="{{ route('beranda') }}"
                                    class="bg-gray-100 text-gray-700 border-2 border-gray-200 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl text-sm sm:text-base font-semibold hover:bg-gray-200 transition-all duration-300">
                                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>

    <style>
        select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%235AC9E4' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        select option {
            background: white;
            color: #1f2937;
            padding: 8px;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @media (max-width: 640px) {
            select {
                font-size: 14px;
            }
        }
    </style>
@endsection