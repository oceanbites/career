@extends('layouts.dashboard')

@section('page-title', 'Peserta Kursus')
@section('page-description', 'Manajemen peserta dan kehadiran')


@section('dashboard-content')
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-800">{{ $course->title }}</h3>
                <p class="text-gray-600 mt-2">{{ $participants->total() }} peserta terdaftar</p>
            </div>
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex-1 max-w-lg">
                <form method="GET" action="{{ route('admin.courses.participants', $course->id) }}">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peserta..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--primary)] focus:border-[var(--primary)] transition-colors">
                    </div>
                </form>

            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($participants as $participant)
                <div
                    class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-start space-x-4 mb-4">
                            <div
                                class="w-12 h-12 bg-[var(--accent)] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-[var(--primary)]"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $participant->user->name }}</h3>
                                <p class="text-gray-500 text-sm truncate">{{ $participant->user->email }}</p>
                                @if ($participant->phone)
                                    <p class="text-gray-500 text-sm mt-1">{{ $participant->phone }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4 space-y-2">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-building text-gray-400 w-4 mr-2"></i>
                                <span class="truncate">{{ $participant->institution }}</span>
                            </div>
                        
                        </div>

                        <div class="mb-5">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">Kehadiran</span>
                                <span
                                    class="text-sm font-bold text-[var(--secondary)]">{{ number_format($participant->attendance_percentage, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-[var(--gradient-start)] to-[var(--gradient-end)] h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $participant->attendance_percentage }}%"></div>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600 mt-2">
                                <span>{{ $participant->attended_sessions }}/{{ $participant->total_sessions }} sesi</span>
                                @if ($participant->missed_count > 0)
                                    <span class="text-red-500 font-medium">Absen: {{ $participant->missed_count }}</span>
                                @endif
                            </div>
                        </div>

                        @if ($participant->missed_count > 0)
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
                                <div class="flex items-start">
                                    <i
                                        class="fas fa-exclamation-triangle text-red-500 text-sm mt-0.5 mr-2 flex-shrink-0"></i>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-red-700 font-medium text-sm">Tidak hadir
                                            {{ $participant->missed_count }} sesi</p>
                                        @if ($participant->missed_sessions)
                                            <p class="text-red-600 text-xs mt-1">Sesi:
                                                {{ implode(', ', $participant->missed_sessions) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="space-y-2">
                            @if ($participant->attendance_percentage >= 80 && !$participant->certificate_path)
                                <button onclick="openCertificateModal({{ $participant->id }})"
                                    class="w-full bg-[var(--primary)] hover:bg-[var(--primary-dark)] text-white py-2.5 px-4 rounded-lg font-medium transition-colors inline-flex items-center justify-center">
                                    <i class="fas fa-upload mr-2"></i>Upload Sertifikat
                                </button>
                            @elseif($participant->certificate_path)
                                <div class="grid grid-cols-1 gap-2">
                                    <a href="{{ asset('storage/' . $participant->certificate_path) }}" target="_blank"
                                        class="bg-green-50 hover:bg-green-100 text-green-600 py-2 px-3 rounded-lg font-medium transition-colors text-sm inline-flex items-center justify-center">
                                        <i class="fas fa-eye mr-1"></i>Lihat
                                    </a>
                               
                                </div>
                            @else
                                <div
                                    class="w-full bg-gray-100 text-gray-500 py-2.5 px-4 rounded-lg font-medium text-center text-sm">
                                    <i class="fas fa-lock mr-2"></i>Sertifikat Belum Dapat Di Unggah
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($participants->isEmpty())
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Peserta</h3>
                <p class="text-gray-500">Kursus ini belum memiliki peserta yang terdaftar</p>
            </div>
        @endif

        <div class="mt-12">
            {{ $participants->appends(request()->query())->links() }}
        </div>
    </div>

    <div id="certificateModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl w-full max-w-md">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Upload Sertifikat</h3>
                <button onclick="closeCertificateModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <form id="certificateForm" enctype="multipart/form-data" class="p-6">
                @csrf
                <input type="hidden" id="registrationId" name="registration_id">

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Sertifikat</label>
                    <input type="file" name="certificate" accept=".pdf" required
                        class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[var(--primary)] focus:border-[var(--primary)]">
                    <p class="text-xs text-gray-500 mt-2">Format: PDF (Maks. 5MB)</p>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeCertificateModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 px-4 rounded-lg font-medium transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 bg-[var(--primary)] hover:bg-[var(--primary-dark)] text-white py-3 px-4 rounded-lg font-medium transition-colors">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCertificateModal(registrationId) {
            document.getElementById('registrationId').value = registrationId;
            document.getElementById('certificateModal').classList.remove('hidden');
        }

        function closeCertificateModal() {
            document.getElementById('certificateModal').classList.add('hidden');
            document.getElementById('certificateForm').reset();
        }

        document.getElementById('certificateForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const registrationId = document.getElementById('registrationId').value;

            fetch(`{{ url('/admin/certificates') }}/${registrationId}/upload`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: formData
                })
                .then(async response => {
                    if (!response.ok) {

                        let errorMessage = 'Terjadi kesalahan saat mengupload';
                        try {
                            const err = await response.json();
                            if (err.message) errorMessage = err.message;
                        } catch (e) {}
                        throw new Error(errorMessage);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.message || 'Sertifikat berhasil diupload!',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: data.message || 'Gagal mengupload sertifikat'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Terjadi kesalahan saat mengupload'
                    });
                });
        });

        document.getElementById('certificateModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCertificateModal();
            }
        });
    </script>
@endsection
