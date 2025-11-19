@extends('layouts.app')

@section('title', 'ITERA Career Development Center - Tingkatkan Skillmu')

@section('content')

    <section id="beranda" class="pt-20 sm:pt-24 pb-12 sm:pb-16 lg:pb-20 bg-white relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-64 sm:w-96 h-64 sm:h-96 bg-[var(--accent-light)] rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl opacity-50">
        </div>
        <div
            class="absolute bottom-0 left-0 w-48 sm:w-72 h-48 sm:h-72 bg-[var(--accent)] rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl opacity-40">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="text-center lg:text-left">
                    <div
                        class="inline-flex items-center bg-[var(--accent-light)] px-3 sm:px-4 py-2 rounded-full text-[var(--primary-dark)] font-bold text-xs sm:text-sm mb-4 sm:mb-6 border border-[var(--accent-dark)]">
                        <span class="mr-2">🚀</span> Platform Pembelajaran Terdepan
                    </div>

                    <h2
                        class="text-2xl sm:text-3xl lg:text-5xl font-bold text-[var(--text-dark)] leading-tight mb-4 sm:mb-6">
                        Tingkatkan Karier dengan
                        <span class="text-[var(--primary)] relative inline-block">
                            Skill Digital
                            <svg class="absolute -bottom-1 left-0 w-full h-3" viewBox="0 0 200 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 10C50 2 150 2 198 10" stroke="var(--primary-light)" stroke-width="3"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                    </h2>

                    <p
                        class="text-sm sm:text-base text-[var(--text-muted)] mb-6 sm:mb-8 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Bergabunglah dengan ribuan profesional yang telah sukses meningkatkan kompetensi mereka melalui
                        kurikulum standar industri.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center lg:justify-start">
                        <a href="{{ route('courses.available') }}"
                            class="bg-[var(--primary)] text-white px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-bold text-sm sm:text-base text-center hover:bg-[var(--primary-dark)] transition-all duration-300 shadow-lg hover:shadow-xl hover:shadow-[var(--shadow-primary)]">
                            Mulai Belajar
                        </a>
                        <a href="#kursus"
                            class="bg-white border-2 border-[var(--primary)] text-[var(--primary)] px-6 sm:px-8 py-3 sm:py-4 rounded-xl font-bold text-sm sm:text-base text-center hover:bg-[var(--accent-light)] transition-all duration-300">
                            Jelajahi Kursus
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 max-w-md sm:max-w-none mx-auto">
                    <div
                        class="bg-white p-4 sm:p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-[var(--accent-dark)] transform hover:-translate-y-1 flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-[var(--accent-light)] rounded-xl flex items-center justify-center mb-3 sm:mb-4 text-[var(--primary)]">
                            <i class="fas fa-users text-xl sm:text-2xl"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-[var(--text-dark)]">5000+</h3>
                        <p class="text-xs sm:text-sm text-[var(--text-muted)] font-medium mt-1">Alumni Sukses</p>
                    </div>

                    <div
                        class="bg-white p-4 sm:p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 border border-[var(--accent-dark)] transform hover:-translate-y-1 flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-[var(--accent-light)] rounded-xl flex items-center justify-center mb-3 sm:mb-4 text-[var(--primary)]">
                            <i class="fas fa-certificate text-xl sm:text-2xl"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-[var(--text-dark)]">150+</h3>
                        <p class="text-xs sm:text-sm text-[var(--text-muted)] font-medium mt-1">Sertifikasi</p>
                    </div>

                    <div
                        class="bg-[var(--primary)] p-4 sm:p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 bg-white/20 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                            <i class="fas fa-chart-line text-white text-xl sm:text-2xl"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white">95%</h3>
                        <p class="text-xs sm:text-sm text-white/90 font-medium mt-1">Kelulusan & Penyaluran</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kursus" class="py-12 sm:py-16 lg:py-20 bg-[var(--accent-light)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 sm:mb-12 gap-4">
                <div class="max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl font-bold text-[var(--text-dark)] mb-2 sm:mb-4">Kursus<span
                            class="text-[var(--primary)]"> Unggulan</span></h2>
                    <p class="text-sm sm:text-base text-[var(--text-muted)]">
                        Pilih program intensif yang dirancang khusus untuk kebutuhan industri saat ini.
                    </p>
                </div>
                <a href="{{ route('courses.available') }}"
                    class="text-[var(--primary)] font-bold text-sm sm:text-base hover:text-[var(--primary-dark)] flex items-center group whitespace-nowrap">
                    Lihat Semua
                    <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                @foreach ($courses as $course)
                    <div
                        class="bg-white rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 group border border-[var(--accent-dark)] h-full flex flex-col transform hover:-translate-y-2">
                        <div class="h-40 sm:h-48 lg:h-52 relative bg-[var(--accent)] overflow-hidden">
                            @if ($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center text-[var(--primary)] text-3xl sm:text-4xl">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                            @endif
                            <div
                                class="absolute top-3 left-3 bg-white px-3 py-1 rounded-lg text-xs font-bold text-[var(--text-dark)] uppercase tracking-wider shadow-sm">
                                {{ $course->category }}
                            </div>
                        </div>

                        <div class="p-4 sm:p-6 flex-1 flex flex-col">
                            <div class="flex items-center gap-2 mb-2 sm:mb-3 text-xs sm:text-sm text-[var(--text-muted)]">
                                <i class="fas fa-calendar text-[var(--primary)]"></i>
                                <span>{{ \Carbon\Carbon::parse($course->date)->format('d M Y') }}</span>
                            </div>

                            <h3
                                class="text-base sm:text-lg lg:text-xl font-bold text-[var(--text-dark)] mb-2 sm:mb-3 line-clamp-2">
                                {{ $course->title }}
                            </h3>

                            <p class="text-xs sm:text-sm text-[var(--text-muted)] mb-4 sm:mb-6 line-clamp-2 flex-1">
                                {{ Str::limit($course->description, 100) }}
                            </p>

                            <div class="pt-4 sm:pt-6 border-t border-[var(--accent)] mt-auto space-y-3 sm:space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[var(--accent-light)] flex items-center justify-center text-[var(--primary)] text-xs">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span
                                            class="text-xs sm:text-sm font-medium text-[var(--text-dark)]">{{ Str::limit($course->instructor ?? 'Tim Ahli', 15) }}</span>
                                    </div>
                                    <span
                                        class="text-xs sm:text-sm font-bold text-[var(--primary)] bg-[var(--accent-light)] px-2 sm:px-3 py-1 rounded-lg">
                                        {{ max($course->quota - $course->registrations->count(), 0) }} Slot
                                    </span>
                                </div>

                                <a href="{{ route('courses-show.landing', $course->id) }}"
                                    class="block w-full bg-[var(--primary)] text-white font-bold text-xs sm:text-sm text-center py-2.5 sm:py-3 rounded-xl hover:bg-[var(--primary-dark)] transition-all duration-300 shadow-md hover:shadow-lg">
                                    Detail Kursus
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="tentang" class="py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-center">
                <div class="order-2 lg:order-1">
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:gap-6">
                        <div
                            class="bg-white p-4 sm:p-6 rounded-xl shadow-md border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300 hover:border-[var(--primary-light)]">
                            <i class="fas fa-bullseye text-2xl sm:text-3xl text-[var(--primary)] mb-3 sm:mb-4"></i>
                            <h3 class="font-bold text-[var(--text-dark)] text-sm sm:text-base lg:text-lg mb-1 sm:mb-2">Visi
                                Jelas</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-muted)]">Mencetak talenta digital berstandar
                                global.</p>
                        </div>

                        <div
                            class="bg-white p-4 sm:p-6 rounded-xl shadow-md border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300 hover:border-[var(--primary-light)] mt-6 lg:mt-8">
                            <i
                                class="fas fa-chalkboard-teacher text-2xl sm:text-3xl text-[var(--primary)] mb-3 sm:mb-4"></i>
                            <h3 class="font-bold text-[var(--text-dark)] text-sm sm:text-base lg:text-lg mb-1 sm:mb-2">
                                Mentor Ahli</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-muted)]">Belajar langsung dari praktisi industri.
                            </p>
                        </div>

                        <div
                            class="bg-white p-4 sm:p-6 rounded-xl shadow-md border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300 hover:border-[var(--primary-light)]">
                            <i class="fas fa-handshake text-2xl sm:text-3xl text-[var(--primary)] mb-3 sm:mb-4"></i>
                            <h3 class="font-bold text-[var(--text-dark)] text-sm sm:text-base lg:text-lg mb-1 sm:mb-2">
                                Koneksi</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-muted)]">Jaringan luas dengan ratusan mitra
                                industri.</p>
                        </div>

                        <div
                            class="bg-white p-4 sm:p-6 rounded-xl shadow-md border border-[var(--accent-dark)] hover:shadow-lg transition-all duration-300 hover:border-[var(--primary-light)] mt-6 lg:mt-8">
                            <i class="fas fa-medal text-2xl sm:text-3xl text-[var(--primary)] mb-3 sm:mb-4"></i>
                            <h3 class="font-bold text-[var(--text-dark)] text-sm sm:text-base lg:text-lg mb-1 sm:mb-2">
                                Sertifikasi</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-muted)]">Bukti kompetensi yang diakui nasional.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <span
                        class="text-[var(--primary)] font-bold tracking-wider uppercase text-xs sm:text-sm mb-2 block">Tentang
                        Kami</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[var(--text-dark)] mb-4 sm:mb-6">ITERA Career <span
                            class="text-[var(--primary)]">Development Center</span></h2>
                    <p class="text-sm sm:text-base text-[var(--text-muted)] leading-relaxed mb-4 sm:mb-6">
                        Kami berdedikasi untuk menjembatani dunia akademik dengan kebutuhan industri. Melalui kurikulum yang
                        dinamis dan metode pembelajaran praktis, kami memastikan setiap lulusan memiliki skill yang relevan.
                    </p>
                    <p class="text-sm sm:text-base text-[var(--text-muted)] leading-relaxed mb-6 sm:mb-8">
                        Berdiri sejak 2018, kami telah menjadi partner terpercaya bagi mahasiswa dan profesional dalam
                        mengembangkan potensi karier mereka di era digital.
                    </p>

                    <div class="flex items-center gap-6 sm:gap-8 border-t-2 border-[var(--accent)] pt-6 sm:pt-8">
                        <div class="text-center sm:text-left">
                            <h3 class="text-3xl sm:text-4xl font-bold text-[var(--primary)]">2018</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-dark)] font-medium mt-1">Tahun Berdiri</p>
                        </div>
                        <div class="text-center sm:text-left">
                            <h3 class="text-3xl sm:text-4xl font-bold text-[var(--primary)]">100+</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-dark)] font-medium mt-1">Partner Industri</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-12 sm:py-16 lg:py-20 bg-[var(--accent-light)] border-t-2 border-[var(--accent)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-12 lg:mb-16">
                <div
                    class="inline-block bg-[var(--secondary)] text-white px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    HUBUNGI KAMI
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-[var(--text-dark)] mb-3 sm:mb-4">
                    Mari <span class="text-[var(--primary)]">Terhubung</span>
                </h2>
                <p class="text-sm sm:text-base text-[var(--text-muted)]">
                    Punya pertanyaan seputar program atau pendaftaran? Tim kami siap membantu Anda.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">

                <div
                    class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-[var(--accent)]">
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-[var(--accent-light)] rounded-full blur-3xl transform translate-x-32 -translate-y-32 group-hover:scale-150 transition-transform duration-700">
                    </div>

                    <div class="relative p-6 sm:p-8 lg:p-12">
                        <div class="flex items-center gap-4 mb-6 sm:mb-8">
                            <div
                                class="w-12 h-12 sm:w-16 sm:h-16 bg-[var(--primary)] rounded-2xl flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform duration-500">
                                <i class="fas fa-address-card text-xl sm:text-2xl text-white"></i>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold text-[var(--text-dark)]">Informasi Kontak</h3>
                        </div>

                        <div class="space-y-4 sm:space-y-6">
                            <div
                                class="flex items-start gap-4 p-5 bg-[var(--accent-light)] rounded-2xl hover:bg-[var(--accent)] hover:shadow-md transition-all duration-300 group/item">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 bg-[var(--accent)] group-hover/item:bg-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm transition-colors duration-300">
                                    <i
                                        class="fas fa-map-marker-alt text-white group-hover/item:text-[var(--primary)] text-base sm:text-lg transition-colors duration-300"></i>
                                </div>
                                <div>
                                    <h4
                                        class="text-base sm:text-lg font-bold text-[var(--text-dark)] group-hover/item:text-white mb-2 transition-colors duration-300">
                                        Lokasi Kampus</h4>
                                    <p
                                        class="text-xs sm:text-sm text-[var(--text-muted)] group-hover/item:text-white leading-relaxed transition-colors duration-300">
                                        Jalan Terusan Ryacudu<br>
                                        Way Huwi, Jati Agung<br>
                                        Lampung Selatan 35365
                                    </p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-4 p-5 bg-[var(--accent-light)] rounded-2xl hover:bg-[var(--accent)] hover:shadow-md transition-all duration-300 group/item">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 bg-[var(--accent)] group-hover/item:bg-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm transition-colors duration-300">
                                    <i
                                        class="fas fa-phone-alt text-white group-hover/item:text-[var(--primary)] text-base sm:text-lg transition-colors duration-300"></i>
                                </div>
                                <div>
                                    <h4
                                        class="text-base sm:text-lg font-bold text-[var(--text-dark)] group-hover/item:text-white mb-2 transition-colors duration-300">
                                        Kontak Langsung</h4>
                                    <div class="space-y-2">
                                        <a href="tel:07218030188"
                                            class="flex items-center gap-2 text-xs sm:text-sm text-[var(--text-muted)] group-hover/item:text-white hover:underline transition-colors">
                                            <i class="fas fa-phone text-xs"></i>
                                            <span>(0721) 8030188</span>
                                        </a>
                                        <a href="https://wa.me/6281234567890"
                                            class="flex items-center gap-2 text-xs sm:text-sm text-[var(--text-muted)] group-hover/item:text-white hover:underline transition-colors">
                                            <i class="fab fa-whatsapp text-xs"></i>
                                            <span>+62 812-3456-7890</span>
                                        </a>
                                        <a href="mailto:cdc@itera.ac.id"
                                            class="flex items-center gap-2 text-xs sm:text-sm text-[var(--text-muted)] group-hover/item:text-white hover:underline transition-colors">
                                            <i class="fas fa-envelope text-xs"></i>
                                            <span>cdc@itera.ac.id</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="group relative bg-[var(--primary)] rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-[var(--accent-dark)]">

                    <div class="relative p-6 sm:p-8 lg:p-12 h-full flex flex-col">
                        <div class="flex items-center gap-4 mb-6 sm:mb-8">
                            <div
                                class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg transform group-hover:-rotate-12 transition-transform duration-500">
                                <i class="fas fa-clock text-xl sm:text-2xl text-white"></i>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white">Jam Operasional</h3>
                        </div>

                        <div class="flex-grow space-y-3 sm:space-y-4 mb-6 sm:mb-8">
                            <div
                                class="flex items-center justify-between p-5 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                    <span class="text-white/90 font-medium text-xs sm:text-sm">Senin - Jumat</span>
                                </div>
                                <span class="text-white font-bold text-xs sm:text-sm">08:00 - 17:00</span>
                            </div>

                            <div
                                class="flex items-center justify-between p-5 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-white rounded-full"></div>
                                    <span class="text-white/90 font-medium text-xs sm:text-sm">Sabtu</span>
                                </div>
                                <span class="text-white font-bold text-xs sm:text-sm">08:00 - 12:00</span>
                            </div>

                            <div
                                class="flex items-center justify-between p-5 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 hover:bg-white/20 transition-all duration-300">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 bg-white rounded-full"></div>
                                    <span class="text-white/90 font-medium text-xs sm:text-sm">Minggu</span>
                                </div>
                                <span
                                    class="bg-[var(--accent-dark)] px-4 py-2 rounded-xl text-white font-bold border border-white/20 text-xs sm:text-sm">Tutup</span>
                            </div>
                        </div>

                        <div class="pt-6 sm:pt-8 border-t border-white/20">
                            <p class="text-white/90 font-medium mb-3 sm:mb-4 text-xs sm:text-sm">Ikuti update terbaru kami:
                            </p>
                            <div class="flex gap-3 flex-wrap">
                                <a href="https://www.instagram.com/karier.itera/" target="_blank"
                                    class="w-9 h-9 sm:w-12 sm:h-12 bg-white/10 backdrop-blur-sm hover:bg-white hover:text-[var(--primary)] rounded-xl flex items-center justify-center transition-all duration-300 border border-white/20 text-white transform hover:scale-110">
                                    <i class="fab fa-instagram text-sm sm:text-lg"></i>
                                </a>
                                <a href="https://tracerstudy.itera.ac.id/" target="_blank"
                                    class="w-9 h-9 sm:w-12 sm:h-12 bg-white/10 backdrop-blur-sm hover:bg-white hover:text-[var(--primary)] rounded-xl flex items-center justify-center transition-all duration-300 border border-white/20 text-white transform hover:scale-110">
                                    <i class="fas fa-globe text-sm sm:text-lg"></i>
                                </a>
                                <a href="#"
                                    class="w-9 h-9 sm:w-12 sm:h-12 bg-white/10 backdrop-blur-sm hover:bg-white hover:text-[var(--primary)] rounded-xl flex items-center justify-center transition-all duration-300 border border-white/20 text-white transform hover:scale-110">
                                    <i class="fab fa-linkedin-in text-sm sm:text-lg"></i>
                                </a>
                                <a href="#"
                                    class="w-9 h-9 sm:w-12 sm:h-12 bg-white/10 backdrop-blur-sm hover:bg-white hover:text-[var(--primary)] rounded-xl flex items-center justify-center transition-all duration-300 border border-white/20 text-white transform hover:scale-110">
                                    <i class="fab fa-youtube text-sm sm:text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
