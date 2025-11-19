@extends('layouts.dashboard')

@section('page-title', 'Form Evaluasi')
@section('page-description', 'Isi Evaluasi Mengenai Kursus Yang Telah Diikuti')

@section('dashboard-content')

    <div class="min-h-screen bg-gray-50 py-4 sm:py-12 mt-2">
        <div class="max-w-4xl mx-auto px-2 sm:px-4 lg:px-8">

            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-3 sm:p-6 mb-4 sm:mb-8">
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <div class="w-10 h-10 sm:w-16 sm:h-16 bg-orange-500 rounded-lg sm:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-star text-white text-lg sm:text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-lg sm:text-2xl font-bold text-gray-900 truncate">Evaluasi Kursus</h1>
                        <p class="text-sm sm:text-base text-gray-600 truncate">{{ $course->title }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-8">
                
                <div class="mb-6 sm:mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Form Evaluasi</h2>
                            <p class="text-sm sm:text-base text-gray-600">Berikan feedback Anda untuk membantu kami meningkatkan kualitas kursus</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-center space-x-2 sm:space-x-4 mt-6">
                        <div class="flex items-center">
                            <div id="step1-indicator" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-xs sm:text-base">1</div>
                            <span id="step1-text" class="ml-1 sm:ml-2 text-xs sm:text-base font-semibold text-orange-500">Data</span>
                        </div>
                        <div class="w-8 sm:w-16 h-1 bg-gray-200"></div>
                        <div class="flex items-center">
                            <div id="step2-indicator" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-xs sm:text-base">2</div>
                            <span id="step2-text" class="ml-1 sm:ml-2 text-xs sm:text-base font-semibold text-gray-400">Penilaian</span>
                        </div>
                        <div class="w-8 sm:w-16 h-1 bg-gray-200"></div>
                        <div class="flex items-center">
                            <div id="step3-indicator" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-xs sm:text-base">3</div>
                            <span id="step3-text" class="ml-1 sm:ml-2 text-xs sm:text-base font-semibold text-gray-400">Dampak</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('courses.evaluation.store', $course->id) }}" method="POST" class="space-y-6 sm:space-y-8">
                    @csrf

                    <div id="step1-content">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-6">
                            <h3 class="font-semibold text-gray-900 mb-3 sm:mb-4 flex items-center text-sm sm:text-base">
                                <i class="fas fa-info-circle text-orange-500 mr-2"></i>
                                Informasi Kursus
                            </h3>
                            <div class="grid gap-4 text-xs sm:text-sm">
                                <div class="space-y-2">
                                    <div class="flex justify-between items-start">
                                        <span class="text-gray-600 flex-shrink-0">Kursus:</span>
                                        <span class="font-medium text-right ml-2">{{ $course->title }}</span>
                                    </div>
                                    <div class="flex justify-between items-start">
                                        <span class="text-gray-600 flex-shrink-0">Instruktur:</span>
                                        <span class="font-medium text-right ml-2">{{ $course->instructor }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-6">
                            <div class="flex items-start">
                                <i class="fas fa-user text-amber-500 mr-2 sm:mr-3 mt-1 flex-shrink-0"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Data Peserta</h4>
                                    <p class="text-xs sm:text-sm text-gray-700">Pertanyaan 1-3: Isi data Anda dengan lengkap</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    1. Semester Saat Ini <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @foreach(['1-2', '3-4', '5-6', '7 ke atas'] as $semester)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="semester_saat_ini" value="{{ $semester }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $semester }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('semester_saat_ini')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    2. Pelatihan karir apa saja yang telah Anda ikuti selama kuliah? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @foreach(['Penulisan CV dan surat lamaran', 'Simulasi wawancara kerja', 'Pelatihan personal branding', 'Pengenalan dunia kerja dan industri', 'Persiapan studi lanjut', 'Kewirausahaan', 'Pelatihan lainnya'] as $pelatihan)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="checkbox" name="pelatihan_diikuti[]" value="{{ $pelatihan }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 rounded focus:ring-orange-500 focus:ring-2 pelatihan-checkbox">
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $pelatihan }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('pelatihan_diikuti')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    3. Kapan Anda mengikuti pelatihan tersebut? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @foreach(['Dalam 6 bulan terakhir', 'Dalam 1 tahun terakhir', 'Lebih dari 1 tahun lalu', 'hari ini'] as $waktu)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="waktu_pelatihan" value="{{ $waktu }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $waktu }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('waktu_pelatihan')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 sm:justify-between pt-6 border-t border-gray-100">
                            <a href="{{ route('user.courses') }}"
                                class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 text-gray-700 rounded-xl sm:rounded-2xl font-semibold hover:bg-gray-50 transition-all duration-300 text-center text-sm sm:text-base">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </a>
                            <button type="button" id="nextBtn1"
                                class="w-full sm:w-auto px-8 sm:px-12 py-3 sm:py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl sm:rounded-2xl font-bold text-sm sm:text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                Selanjutnya
                                <i class="fas fa-arrow-right ml-2 sm:ml-3"></i>
                            </button>
                        </div>
                    </div>

                    <div id="step2-content" class="hidden">
                        <div class="bg-green-50 border border-green-200 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-6">
                            <div class="flex items-start">
                                <i class="fas fa-clipboard-check text-green-500 mr-2 sm:mr-3 mt-1 flex-shrink-0 text-xl"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Penilaian Kegiatan</h4>
                                    <p class="text-xs sm:text-sm text-gray-700">Pertanyaan 4-8: Berikan penilaian terhadap penyelenggaraan workshop</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    4. Materi pelatihan mudah dipahami <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="materi_pemahaman" value="{{ $i }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $i }} - {{ $i == 1 ? 'Sangat Setuju' : ($i == 2 ? 'Setuju' : ($i == 3 ? 'Netral' : ($i == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('materi_pemahaman')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    5. Bagaimana penilaian Anda terhadap penyelenggaraan workshop secara keseluruhan? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @for($i = 1; $i <= 4; $i++)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="penyelenggaraan_keseluruhan" value="{{ $i }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $i }} - {{ $i == 1 ? 'Sangat Setuju' : ($i == 2 ? 'Setuju' : ($i == 3 ? 'Tidak Setuju' : 'Sangat Tidak Setuju')) }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('penyelenggaraan_keseluruhan')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    6. Bagaimana menurut Anda tentang fasilitas pendukung (ruangan, peralatan, konsumsi, dsb.)? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="fasilitas_pendukung" value="{{ $i }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $i }} - {{ $i == 1 ? 'Sangat Baik' : ($i == 2 ? 'Baik' : ($i == 3 ? 'Cukup' : ($i == 4 ? 'Kurang Baik' : 'Tidak Baik'))) }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('fasilitas_pendukung')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    7. Apakah workshop ini menambah pemahaman Anda terkait KLHS? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="pemahaman_klhs" value="{{ $i }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $i }} - {{ $i == 1 ? 'Sangat Setuju' : ($i == 2 ? 'Setuju' : ($i == 3 ? 'Netral' : ($i == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('pemahaman_klhs')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    8. Bagaimana menurut Anda mengenai kejelasan tujuan workshop? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="tujuan_kejelasan" value="{{ $i }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $i }} - {{ $i == 1 ? 'Sangat Setuju' : ($i == 2 ? 'Setuju' : ($i == 3 ? 'Netral' : ($i == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('tujuan_kejelasan')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 sm:justify-between pt-6 border-t border-gray-100">
                            <button type="button" id="prevBtn1"
                                class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 text-gray-700 rounded-xl sm:rounded-2xl font-semibold hover:bg-gray-50 transition-all duration-300 text-center text-sm sm:text-base">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </button>
                            <button type="button" id="nextBtn2"
                                class="w-full sm:w-auto px-8 sm:px-12 py-3 sm:py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl sm:rounded-2xl font-bold text-sm sm:text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                Selanjutnya
                                <i class="fas fa-arrow-right ml-2 sm:ml-3"></i>
                            </button>
                        </div>
                    </div>

                    <div id="step3-content" class="hidden">
                        <div class="bg-purple-50 border border-purple-200 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-6">
                            <div class="flex items-start">
                                <i class="fas fa-lightbulb text-purple-500 mr-2 sm:mr-3 mt-1 flex-shrink-0 text-xl"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Dampak Kegiatan</h4>
                                    <p class="text-xs sm:text-sm text-gray-700">Pertanyaan 9-12: Berikan penilaian dampak dan saran Anda</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    9. Apakah workshop ini bermanfaat bagi pekerjaan/penelitian Anda? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="manfaat_workshop" value="{{ $i }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $i }} - {{ $i == 1 ? 'Sangat Bermanfaat' : ($i == 2 ? 'Bermanfaat' : ($i == 3 ? 'Cukup Bermanfaat' : ($i == 4 ? 'Kurang Bermanfaat' : 'Tidak Bermanfaat'))) }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('manfaat_workshop')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    10. Apakah Anda bersedia mengikuti kegiatan sejenis di masa mendatang? <span class="text-red-500">*</span>
                                </label>
                                <div class="space-y-2">
                                    @foreach(['YA', 'TIDAK'] as $jawaban)
                                        <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                            <input type="radio" name="bersedia_ikut_lagi" value="{{ $jawaban }}" 
                                                class="w-4 h-4 sm:w-5 sm:h-5 text-orange-500 focus:ring-orange-500 focus:ring-2"
                                                required>
                                            <span class="text-xs sm:text-sm text-gray-700">{{ $jawaban }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('bersedia_ikut_lagi')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    11. Apa yang perlu ditambahkan atau diperbaiki untuk pelatihan berikutnya?
                                </label>
                                <textarea name="saran_perbaikan" rows="5"
                                    class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-orange-500 focus:ring-0 transition-colors duration-300 resize-none text-sm sm:text-base"
                                    placeholder="Berikan saran perbaikan untuk pelatihan berikutnya..."></textarea>
                                @error('saran_perbaikan')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200">
                                <label class="block text-sm sm:text-base font-semibold text-gray-900 mb-4">
                                    12. Apa pelatihan yang Anda butuhkan untuk menunjang pengembangan diri Anda dalam menghadapi dunia kerja dan lanjut studi?
                                </label>
                                <textarea name="pelatihan_dibutuhkan" rows="5"
                                    class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-orange-500 focus:ring-0 transition-colors duration-300 resize-none text-sm sm:text-base"
                                    placeholder="Tuliskan pelatihan yang Anda butuhkan untuk pengembangan diri..."></textarea>
                                @error('pelatihan_dibutuhkan')
                                    <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 rounded-xl sm:rounded-2xl p-4 sm:p-6 mt-6">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-amber-500 mr-2 sm:mr-3 mt-1 flex-shrink-0"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Informasi:</h4>
                                    <ul class="text-xs sm:text-sm text-gray-700 space-y-1">
                                        <li>• Pastikan semua pertanyaan wajib sudah dijawab</li>
                                        <li>• Evaluasi Anda akan membantu meningkatkan kualitas workshop</li>
                                        <li>• Klik tombol Kirim Evaluasi untuk menyelesaikan</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 sm:justify-between pt-6 border-t border-gray-100">
                            <button type="button" id="prevBtn2"
                                class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 border-2 border-gray-300 text-gray-700 rounded-xl sm:rounded-2xl font-semibold hover:bg-gray-50 transition-all duration-300 text-center text-sm sm:text-base">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </button>
                            <button type="submit"
                                class="w-full sm:w-auto px-8 sm:px-12 py-3 sm:py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl sm:rounded-2xl font-bold text-sm sm:text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-2 sm:mr-3"></i>
                                Kirim Evaluasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="mt-4 sm:mt-6 p-3 sm:p-4 bg-gray-100 rounded-xl sm:rounded-2xl">
                <div class="flex items-start text-xs sm:text-sm text-gray-600">
                    <i class="fas fa-shield-alt text-green-500 mr-2 flex-shrink-0 mt-0.5"></i>
                    <span>Evaluasi membantu meningkatkan kualitas kursus dan pengalaman peserta lainnya</span>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const step1Content = document.getElementById('step1-content');
                const step2Content = document.getElementById('step2-content');
                const step3Content = document.getElementById('step3-content');
                
                const nextBtn1 = document.getElementById('nextBtn1');
                const nextBtn2 = document.getElementById('nextBtn2');
                const prevBtn1 = document.getElementById('prevBtn1');
                const prevBtn2 = document.getElementById('prevBtn2');

                const step1Indicator = document.getElementById('step1-indicator');
                const step2Indicator = document.getElementById('step2-indicator');
                const step3Indicator = document.getElementById('step3-indicator');
                const step1Text = document.getElementById('step1-text');
                const step2Text = document.getElementById('step2-text');
                const step3Text = document.getElementById('step3-text');

                function checkStep1Complete() {
                    const semesterChecked = document.querySelector('input[name="semester_saat_ini"]:checked');
                    const pelatihanChecked = document.querySelectorAll('input[name="pelatihan_diikuti[]"]:checked').length > 0;
                    const waktuChecked = document.querySelector('input[name="waktu_pelatihan"]:checked');
                    
                    if (semesterChecked && pelatihanChecked && waktuChecked) {
                        nextBtn1.disabled = false;
                    } else {
                        nextBtn1.disabled = true;
                    }
                }

                function checkStep2Complete() {
                    const materiChecked = document.querySelector('input[name="materi_pemahaman"]:checked');
                    const penyelenggaraanChecked = document.querySelector('input[name="penyelenggaraan_keseluruhan"]:checked');
                    const fasilitasChecked = document.querySelector('input[name="fasilitas_pendukung"]:checked');
                    const pemahamanChecked = document.querySelector('input[name="pemahaman_klhs"]:checked');
                    const tujuanChecked = document.querySelector('input[name="tujuan_kejelasan"]:checked');
                    
                    if (materiChecked && penyelenggaraanChecked && fasilitasChecked && pemahamanChecked && tujuanChecked) {
                        nextBtn2.disabled = false;
                    } else {
                        nextBtn2.disabled = true;
                    }
                }

                document.querySelectorAll('input[name="semester_saat_ini"], input[name="pelatihan_diikuti[]"], input[name="waktu_pelatihan"]').forEach(input => {
                    input.addEventListener('change', checkStep1Complete);
                });

                document.querySelectorAll('input[name="materi_pemahaman"], input[name="penyelenggaraan_keseluruhan"], input[name="fasilitas_pendukung"], input[name="pemahaman_klhs"], input[name="tujuan_kejelasan"]').forEach(input => {
                    input.addEventListener('change', checkStep2Complete);
                });

                nextBtn1.addEventListener('click', function() {
                    step1Content.classList.add('hidden');
                    step2Content.classList.remove('hidden');

                    step1Indicator.classList.remove('bg-orange-500');
                    step1Indicator.classList.add('bg-green-500', 'text-white');
                    step1Text.classList.remove('text-orange-500');
                    step1Text.classList.add('text-green-500');

                    step2Indicator.classList.remove('bg-gray-200', 'text-gray-500');
                    step2Indicator.classList.add('bg-orange-500', 'text-white');
                    step2Text.classList.remove('text-gray-400');
                    step2Text.classList.add('text-orange-500');

                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                nextBtn2.addEventListener('click', function() {
                    step2Content.classList.add('hidden');
                    step3Content.classList.remove('hidden');

                    step2Indicator.classList.remove('bg-orange-500');
                    step2Indicator.classList.add('bg-green-500', 'text-white');
                    step2Text.classList.remove('text-orange-500');
                    step2Text.classList.add('text-green-500');

                    step3Indicator.classList.remove('bg-gray-200', 'text-gray-500');
                    step3Indicator.classList.add('bg-orange-500', 'text-white');
                    step3Text.classList.remove('text-gray-400');
                    step3Text.classList.add('text-orange-500');

                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                prevBtn1.addEventListener('click', function() {
                    step2Content.classList.add('hidden');
                    step1Content.classList.remove('hidden');

                    step1Indicator.classList.remove('bg-green-500');
                    step1Indicator.classList.add('bg-orange-500', 'text-white');
                    step1Text.classList.remove('text-green-500');
                    step1Text.classList.add('text-orange-500');

                    step2Indicator.classList.remove('bg-orange-500', 'text-white');
                    step2Indicator.classList.add('bg-gray-200', 'text-gray-500');
                    step2Text.classList.remove('text-orange-500');
                    step2Text.classList.add('text-gray-400');

                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                prevBtn2.addEventListener('click', function() {
                    step3Content.classList.add('hidden');
                    step2Content.classList.remove('hidden');

                    step2Indicator.classList.remove('bg-green-500');
                    step2Indicator.classList.add('bg-orange-500', 'text-white');
                    step2Text.classList.remove('text-green-500');
                    step2Text.classList.add('text-orange-500');

                    step3Indicator.classList.remove('bg-orange-500', 'text-white');
                    step3Indicator.classList.add('bg-gray-200', 'text-gray-500');
                    step3Text.classList.remove('text-orange-500');
                    step3Text.classList.add('text-gray-400');

                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                checkStep1Complete();
                checkStep2Complete();
            });
        </script>
    @endpush
@endsection