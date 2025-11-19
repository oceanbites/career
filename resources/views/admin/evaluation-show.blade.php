@extends('layouts.dashboard')

@section('page-title', 'Evaluasi Kursus: ' . $course->title)
@section('page-description', 'Lihat feedback dari peserta kursus')

@section('dashboard-content')
    <div class="max-w-7xl mx-auto space-y-6">

        <div class="bg-gradient-to-br from-primary to-secondary rounded-2xl shadow-xl p-6 text-white">
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <div
                        class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-chart-bar text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">Evaluasi Kursus</h3>
                        <p class="text-white/90 mt-1">{{ $course->title }}</p>
                    </div>
                </div>
                <button onclick="exportEvaluationsExcel()"
                    class="px-4 py-2.5 bg-white text-primary rounded-xl hover:bg-white/90 transition-all duration-300 font-medium flex items-center gap-2 shadow-lg">
                    <i class="fas fa-download"></i>
                    <span class="hidden sm:inline">Export Excel</span>
                </button>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold mb-1">{{ $evaluations->count() }}</div>
                    <div class="text-sm text-white/80">Total Evaluasi</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold mb-1">{{ $course->registrations->count() }}</div>
                    <div class="text-sm text-white/80">Total Peserta</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-3xl font-bold mb-1">
                        {{ $course->registrations->count() > 0 ? round(($evaluations->count() / $course->registrations->count()) * 100) : 0 }}%
                    </div>
                    <div class="text-sm text-white/80">Response Rate</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-lg font-bold mb-1 truncate">{{ $course->instructor }}</div>
                    <div class="text-sm text-white/80">Instruktur</div>
                </div>
            </div>
        </div>

        <form method="GET" class="bg-white rounded-xl shadow-md border border-gray-100 p-4">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari berdasarkan nama, email..."
                    class="w-full pl-11 pr-20 py-3 bg-gray-50 border-0 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500/30 focus:bg-white placeholder-gray-400 text-gray-700 transition-all duration-300">
                @if (request('search'))
                    <a href="{{ route('admin.courses.evaluations', $course->id) }}"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 px-3 py-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-all duration-300 text-sm font-medium">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>

        @forelse($evaluations as $evaluation)
            <div
                class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">

                <div class="bg-gradient-to-r from-gray-50 to-white p-4 border-b border-gray-100">
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $evaluation->registration->user->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $evaluation->registration->user->email }}</p>
                                @if ($evaluation->registration->phone)
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $evaluation->registration->phone }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col items-end">
                            <span class="text-sm font-medium text-gray-700">
                                {{ \Carbon\Carbon::parse($evaluation->created_at)->format('d M Y, H:i') }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($evaluation->created_at)->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-4 space-y-4">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                        <div class="bg-blue-50 rounded-xl p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-calendar-alt text-blue-600"></i>
                                <h4 class="font-semibold text-gray-900 text-sm">Semester</h4>
                            </div>
                            <p class="text-lg font-bold text-blue-700">{{ $evaluation->semester_saat_ini ?? '-' }}</p>
                        </div>

                        <div class="bg-purple-50 rounded-xl p-4 lg:col-span-2">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-clock text-purple-600"></i>
                                <h4 class="font-semibold text-gray-900 text-sm">Waktu Pelatihan</h4>
                            </div>
                            <p class="text-sm text-gray-700 font-medium">{{ $evaluation->waktu_pelatihan ?? '-' }}</p>
                        </div>
                    </div>

                    @if ($evaluation->pelatihan_diikuti)
                        <div class="bg-indigo-50 rounded-xl p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-certificate text-indigo-600"></i>
                                <h4 class="font-semibold text-gray-900 text-sm">Pelatihan yang Diikuti</h4>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($evaluation->pelatihan_diikuti as $pelatihan)
                                    <span
                                        class="inline-flex items-center px-3 py-1.5 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-medium">
                                        <i class="fas fa-check-circle mr-1.5"></i>
                                        {{ $pelatihan }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fas fa-chart-line text-green-600"></i>
                            <h4 class="font-semibold text-gray-900">Penilaian Kegiatan</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div
                                class="bg-white rounded-lg p-4 border-l-4 {{ ($evaluation->materi_pemahaman ?? 0) == 1 ? 'border-green-500' : (($evaluation->materi_pemahaman ?? 0) == 2 ? 'border-emerald-500' : (($evaluation->materi_pemahaman ?? 0) == 3 ? 'border-yellow-500' : (($evaluation->materi_pemahaman ?? 0) == 4 ? 'border-orange-500' : 'border-red-500'))) }}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-700 font-medium">Materi Pemahaman</span>
                                    <span
                                        class="text-lg font-bold {{ ($evaluation->materi_pemahaman ?? 0) == 1 ? 'text-green-600' : (($evaluation->materi_pemahaman ?? 0) == 2 ? 'text-emerald-600' : (($evaluation->materi_pemahaman ?? 0) == 3 ? 'text-yellow-600' : (($evaluation->materi_pemahaman ?? 0) == 4 ? 'text-orange-600' : 'text-red-600'))) }}">
                                        {{ $evaluation->materi_pemahaman ?? 0 }}
                                    </span>
                                </div>
                                <span
                                    class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ ($evaluation->materi_pemahaman ?? 0) == 1 ? 'bg-green-100 text-green-700' : (($evaluation->materi_pemahaman ?? 0) == 2 ? 'bg-emerald-100 text-emerald-700' : (($evaluation->materi_pemahaman ?? 0) == 3 ? 'bg-yellow-100 text-yellow-700' : (($evaluation->materi_pemahaman ?? 0) == 4 ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700'))) }}">
                                    {{ ($evaluation->materi_pemahaman ?? 0) == 1 ? 'Sangat Setuju' : (($evaluation->materi_pemahaman ?? 0) == 2 ? 'Setuju' : (($evaluation->materi_pemahaman ?? 0) == 3 ? 'Netral' : (($evaluation->materi_pemahaman ?? 0) == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}
                                </span>
                            </div>

                            <div
                                class="bg-white rounded-lg p-4 border-l-4 {{ ($evaluation->penyelenggaraan_keseluruhan ?? 0) == 1 ? 'border-green-500' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 2 ? 'border-emerald-500' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 3 ? 'border-yellow-500' : 'border-red-500')) }}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-700 font-medium">Penyelenggaraan</span>
                                    <span
                                        class="text-lg font-bold {{ ($evaluation->penyelenggaraan_keseluruhan ?? 0) == 1 ? 'text-green-600' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 2 ? 'text-emerald-600' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 3 ? 'text-yellow-600' : 'text-red-600')) }}">
                                        {{ $evaluation->penyelenggaraan_keseluruhan ?? 0 }}
                                    </span>
                                </div>
                                <span
                                    class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ ($evaluation->penyelenggaraan_keseluruhan ?? 0) == 1 ? 'bg-green-100 text-green-700' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 2 ? 'bg-emerald-100 text-emerald-700' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 3 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                    {{ ($evaluation->penyelenggaraan_keseluruhan ?? 0) == 1 ? 'Sangat Baik' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 2 ? 'Baik' : (($evaluation->penyelenggaraan_keseluruhan ?? 0) == 3 ? 'Cukup' : 'Kurang')) }}
                                </span>
                            </div>

                            <div
                                class="bg-white rounded-lg p-4 border-l-4 {{ ($evaluation->fasilitas_pendukung ?? 0) == 1 ? 'border-green-500' : (($evaluation->fasilitas_pendukung ?? 0) == 2 ? 'border-emerald-500' : (($evaluation->fasilitas_pendukung ?? 0) == 3 ? 'border-yellow-500' : (($evaluation->fasilitas_pendukung ?? 0) == 4 ? 'border-orange-500' : 'border-red-500'))) }}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-700 font-medium">Fasilitas Pendukung</span>
                                    <span
                                        class="text-lg font-bold {{ ($evaluation->fasilitas_pendukung ?? 0) == 1 ? 'text-green-600' : (($evaluation->fasilitas_pendukung ?? 0) == 2 ? 'text-emerald-600' : (($evaluation->fasilitas_pendukung ?? 0) == 3 ? 'text-yellow-600' : (($evaluation->fasilitas_pendukung ?? 0) == 4 ? 'text-orange-600' : 'text-red-600'))) }}">
                                        {{ $evaluation->fasilitas_pendukung ?? 0 }}
                                    </span>
                                </div>
                                <span
                                    class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ ($evaluation->fasilitas_pendukung ?? 0) == 1 ? 'bg-green-100 text-green-700' : (($evaluation->fasilitas_pendukung ?? 0) == 2 ? 'bg-emerald-100 text-emerald-700' : (($evaluation->fasilitas_pendukung ?? 0) == 3 ? 'bg-yellow-100 text-yellow-700' : (($evaluation->fasilitas_pendukung ?? 0) == 4 ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700'))) }}">
                                    {{ ($evaluation->fasilitas_pendukung ?? 0) == 1 ? 'Sangat Setuju' : (($evaluation->fasilitas_pendukung ?? 0) == 2 ? 'Setuju' : (($evaluation->fasilitas_pendukung ?? 0) == 3 ? 'Netral' : (($evaluation->fasilitas_pendukung ?? 0) == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}
                                </span>
                            </div>

                            <div
                                class="bg-white rounded-lg p-4 border-l-4 {{ ($evaluation->pemahaman_klhs ?? 0) == 1 ? 'border-green-500' : (($evaluation->pemahaman_klhs ?? 0) == 2 ? 'border-emerald-500' : (($evaluation->pemahaman_klhs ?? 0) == 3 ? 'border-yellow-500' : (($evaluation->pemahaman_klhs ?? 0) == 4 ? 'border-orange-500' : 'border-red-500'))) }}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-700 font-medium">Pemahaman KLHS</span>
                                    <span
                                        class="text-lg font-bold {{ ($evaluation->pemahaman_klhs ?? 0) == 1 ? 'text-green-600' : (($evaluation->pemahaman_klhs ?? 0) == 2 ? 'text-emerald-600' : (($evaluation->pemahaman_klhs ?? 0) == 3 ? 'text-yellow-600' : (($evaluation->pemahaman_klhs ?? 0) == 4 ? 'text-orange-600' : 'text-red-600'))) }}">
                                        {{ $evaluation->pemahaman_klhs ?? 0 }}
                                    </span>
                                </div>
                                <span
                                    class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ ($evaluation->pemahaman_klhs ?? 0) == 1 ? 'bg-green-100 text-green-700' : (($evaluation->pemahaman_klhs ?? 0) == 2 ? 'bg-emerald-100 text-emerald-700' : (($evaluation->pemahaman_klhs ?? 0) == 3 ? 'bg-yellow-100 text-yellow-700' : (($evaluation->pemahaman_klhs ?? 0) == 4 ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700'))) }}">
                                    {{ ($evaluation->pemahaman_klhs ?? 0) == 1 ? 'Sangat Setuju' : (($evaluation->pemahaman_klhs ?? 0) == 2 ? 'Setuju' : (($evaluation->pemahaman_klhs ?? 0) == 3 ? 'Netral' : (($evaluation->pemahaman_klhs ?? 0) == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}
                                </span>
                            </div>

                            <div
                                class="bg-white rounded-lg p-4 border-l-4 sm:col-span-2 {{ ($evaluation->tujuan_kejelasan ?? 0) == 1 ? 'border-green-500' : (($evaluation->tujuan_kejelasan ?? 0) == 2 ? 'border-emerald-500' : (($evaluation->tujuan_kejelasan ?? 0) == 3 ? 'border-yellow-500' : (($evaluation->tujuan_kejelasan ?? 0) == 4 ? 'border-orange-500' : 'border-red-500'))) }}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm text-gray-700 font-medium">Kejelasan Tujuan</span>
                                    <span
                                        class="text-lg font-bold {{ ($evaluation->tujuan_kejelasan ?? 0) == 1 ? 'text-green-600' : (($evaluation->tujuan_kejelasan ?? 0) == 2 ? 'text-emerald-600' : (($evaluation->tujuan_kejelasan ?? 0) == 3 ? 'text-yellow-600' : (($evaluation->tujuan_kejelasan ?? 0) == 4 ? 'text-orange-600' : 'text-red-600'))) }}">
                                        {{ $evaluation->tujuan_kejelasan ?? 0 }}
                                    </span>
                                </div>
                                <span
                                    class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ ($evaluation->tujuan_kejelasan ?? 0) == 1 ? 'bg-green-100 text-green-700' : (($evaluation->tujuan_kejelasan ?? 0) == 2 ? 'bg-emerald-100 text-emerald-700' : (($evaluation->tujuan_kejelasan ?? 0) == 3 ? 'bg-yellow-100 text-yellow-700' : (($evaluation->tujuan_kejelasan ?? 0) == 4 ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700'))) }}">
                                    {{ ($evaluation->tujuan_kejelasan ?? 0) == 1 ? 'Sangat Setuju' : (($evaluation->tujuan_kejelasan ?? 0) == 2 ? 'Setuju' : (($evaluation->tujuan_kejelasan ?? 0) == 3 ? 'Netral' : (($evaluation->tujuan_kejelasan ?? 0) == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div
                            class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-4 border-l-4 {{ ($evaluation->manfaat_workshop ?? 0) == 1 ? 'border-green-500' : (($evaluation->manfaat_workshop ?? 0) == 2 ? 'border-emerald-500' : (($evaluation->manfaat_workshop ?? 0) == 3 ? 'border-yellow-500' : (($evaluation->manfaat_workshop ?? 0) == 4 ? 'border-orange-500' : 'border-red-500'))) }}">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-lightbulb text-purple-600"></i>
                                <h4 class="font-semibold text-gray-900 text-sm">Manfaat Workshop</h4>
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ ($evaluation->manfaat_workshop ?? 0) == 1 ? 'bg-green-100 text-green-700' : (($evaluation->manfaat_workshop ?? 0) == 2 ? 'bg-emerald-100 text-emerald-700' : (($evaluation->manfaat_workshop ?? 0) == 3 ? 'bg-yellow-100 text-yellow-700' : (($evaluation->manfaat_workshop ?? 0) == 4 ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700'))) }}">
                                    {{ ($evaluation->manfaat_workshop ?? 0) == 1 ? 'Sangat Setuju' : (($evaluation->manfaat_workshop ?? 0) == 2 ? 'Setuju' : (($evaluation->manfaat_workshop ?? 0) == 3 ? 'Netral' : (($evaluation->manfaat_workshop ?? 0) == 4 ? 'Tidak Setuju' : 'Sangat Tidak Setuju'))) }}
                                </span>
                                <span
                                    class="text-2xl font-bold {{ ($evaluation->manfaat_workshop ?? 0) == 1 ? 'text-green-600' : (($evaluation->manfaat_workshop ?? 0) == 2 ? 'text-emerald-600' : (($evaluation->manfaat_workshop ?? 0) == 3 ? 'text-yellow-600' : (($evaluation->manfaat_workshop ?? 0) == 4 ? 'text-orange-600' : 'text-red-600'))) }}">
                                    {{ $evaluation->manfaat_workshop ?? 0 }}
                                </span>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-teal-50 to-cyan-50 rounded-xl p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-redo text-teal-600"></i>
                                <h4 class="font-semibold text-gray-900 text-sm">Bersedia Ikut Lagi</h4>
                            </div>
                            <div class="flex items-center justify-center">
                                <span
                                    class="px-4 py-2 rounded-lg font-bold text-lg {{ $evaluation->bersedia_ikut_lagi == 'YA' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $evaluation->bersedia_ikut_lagi ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if ($evaluation->saran_perbaikan)
                        <div class="bg-amber-50 rounded-xl p-4 border-l-4 border-amber-400">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-comment-dots text-amber-600 mt-1"></i>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 mb-2 text-sm">Saran Perbaikan</h4>
                                    <p class="text-gray-700 text-sm leading-relaxed">{{ $evaluation->saran_perbaikan }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($evaluation->pelatihan_dibutuhkan)
                        <div class="bg-teal-50 rounded-xl p-4 border-l-4 border-teal-400">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-graduation-cap text-teal-600 mt-1"></i>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 mb-2 text-sm">Pelatihan yang Dibutuhkan</h4>
                                    <p class="text-gray-700 text-sm leading-relaxed">
                                        {{ $evaluation->pelatihan_dibutuhkan }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-2xl mx-auto mb-6 flex items-center justify-center">
                    <i class="fas fa-comment-slash text-gray-300 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-600 mb-2">Belum Ada Evaluasi</h3>
                <p class="text-gray-500 mb-6">Peserta belum memberikan evaluasi untuk kursus ini</p>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-lg">
                    <i class="fas fa-info-circle"></i>
                    <span class="text-sm">Evaluasi akan muncul setelah peserta mengirim feedback</span>
                </div>
            </div>
        @endforelse

        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl shadow-md border border-blue-100 p-4">
            <div class="flex items-center justify-center gap-2 text-blue-700">
                <i class="fas fa-sync-alt"></i>
                <span class="text-sm font-medium">Data evaluasi diperbarui secara real-time</span>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
        <script>
            function exportEvaluationsExcel() {
                const evaluations = @json($evaluations->items());
                const course = @json($course);

                const data = evaluations.map(evaluation => {
                    let pelatihanDiikuti = '-';

                    if (evaluation.pelatihan_diikuti) {
                        if (Array.isArray(evaluation.pelatihan_diikuti)) {
                            pelatihanDiikuti = evaluation.pelatihan_diikuti.join(', ');
                        } else if (typeof evaluation.pelatihan_diikuti === 'string') {
                            try {
                                const parsed = JSON.parse(evaluation.pelatihan_diikuti);
                                pelatihanDiikuti = Array.isArray(parsed) ? parsed.join(', ') : evaluation
                                    .pelatihan_diikuti;
                            } catch (e) {
                                pelatihanDiikuti = evaluation.pelatihan_diikuti;
                            }
                        }
                    }

                    return {
                        'Nama': evaluation.registration.user.name,
                        'Email': evaluation.registration.user.email,
                        'Telepon': evaluation.registration.phone || '-',
                        'Semester': evaluation.semester_saat_ini || '-',
                        'Pelatihan Diikuti': pelatihanDiikuti,
                        'Waktu Pelatihan': evaluation.waktu_pelatihan || '-',
                        'Materi Pemahaman': evaluation.materi_pemahaman || '-',
                        'Penyelenggaraan': evaluation.penyelenggaraan_keseluruhan || '-',
                        'Fasilitas': evaluation.fasilitas_pendukung || '-',
                        'Pemahaman KLHS': evaluation.pemahaman_klhs || '-',
                        'Kejelasan Tujuan': evaluation.tujuan_kejelasan || '-',
                        'Manfaat Workshop': evaluation.manfaat_workshop || '-',
                        'Bersedia Ikut Lagi': evaluation.bersedia_ikut_lagi || '-',
                        'Saran Perbaikan': evaluation.saran_perbaikan || '-',
                        'Pelatihan Dibutuhkan': evaluation.pelatihan_dibutuhkan || '-',
                        'Tanggal': new Date(evaluation.created_at).toLocaleDateString('id-ID')
                    };
                });
                const worksheet = XLSX.utils.json_to_sheet(data);
                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, "Evaluations");

                const colWidths = [{
                        wch: 20
                    }, {
                        wch: 25
                    }, {
                        wch: 15
                    }, {
                        wch: 10
                    },
                    {
                        wch: 40
                    }, {
                        wch: 20
                    }, {
                        wch: 15
                    }, {
                        wch: 15
                    },
                    {
                        wch: 12
                    }, {
                        wch: 15
                    }, {
                        wch: 15
                    }, {
                        wch: 15
                    },
                    {
                        wch: 15
                    }, {
                        wch: 40
                    }, {
                        wch: 40
                    }, {
                        wch: 15
                    }
                ];
                worksheet['!cols'] = colWidths;

                XLSX.writeFile(workbook, `evaluasi-${course.title.replace(/\s+/g, '-').toLowerCase()}.xlsx`);
            }
        </script>
    @endpush
@endsection
