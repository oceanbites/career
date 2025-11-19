@extends('layouts.dashboard')

@section('page-title', 'Buat Kursus Baru')
@section('page-description', 'Tambah kursus dan sesi pembelajaran')

@section('dashboard-content')


    <div class="max-w-4xl mx-auto space-y-6">
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <p class="font-bold text-gray-800 mb-6">Informasi Dasar</p>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul Kursus *</label>
                        <input type="text" name="title" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Masukkan judul kursus">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                        <textarea name="description" rows="4" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Deskripsi detail kursus"></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Persyaratan</label>
                        <textarea name="requirements" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Persyaratan peserta (opsional)"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kuota Peserta *</label>
                        <input type="number" name="quota" min="1" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Maksimal peserta">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select name="category" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih kategori</option>
                            <option value="Workshop">Workshop</option>
                            <option value="Teknologi & Digital Skills">Teknologi & Digital Skills</option>
                            <option value="Pengembangan Karir">Pengembangan Karir</option>
                            <option value="Job Fair">Job Fair</option>
                            <option value="Industry Training">Industry Training</option>
                            <option value="Study Preparation">Study Preparation</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Durasi *</label>
                        <input type="text" name="duration" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Contoh: 3 hari, 2 minggu">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Instruktur *</label>
                        <input type="text" name="instructor" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Nama instruktur">
                    </div>

                     <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Instruktur</label>
                        <input type="file" name="profile_instructor" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Batas Pendaftaran *</label>
                        <input type="date" name="registration_deadline" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select name="status" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="aktif">Aktif</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Kursus</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <p class="font-bold text-gray-800 mb-6">Informasi Umum (Opsional)</p>
                <p class="text-sm text-gray-600 mb-4">Kosongkan bagian ini jika kursus memiliki sesi terpisah</p>

                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                        <input type="date" name="date"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu</label>
                        <input type="time" name="time"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                        <input type="text" name="location"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Lokasi kursus">
                    </div>
                </div>
                <div class="mt-3">
                  <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link Pertemuan</label>
                        <input type="text" name="link"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Link Gmeet / Zoom (dapat diisi nanti)">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <p class="font-bold text-gray-800">Sesi Kursus (Opsional)</p>
                        <p class="text-sm text-gray-600">Tambahkan sesi pembelajaran jika kursus memiliki beberapa pertemuan
                        </p>
                    </div>
                    <button type="button" id="addSession"
                        class="bg-accent text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl font-semibold hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center space-x-2">
                        <i class="fas fa-plus mr-2"></i>Tambah Sesi
                    </button>
                </div>

                <div id="sessionsContainer" class="space-y-4">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('admin.courses') }}"
                    class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition-colors text-center">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-primary text-white px-4 sm:px-6 py-2 sm:py-3 rounded-xl font-semibold hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center space-x-2">
                    Simpan Kursus
                </button>
            </div>
        </form>
    </div>

    <script>
        let sessionCount = 0;

        document.getElementById('addSession').addEventListener('click', function() {
            const container = document.getElementById('sessionsContainer');
            const sessionDiv = document.createElement('div');
            sessionDiv.className = 'border border-gray-200 rounded-lg p-4 relative';
            sessionDiv.innerHTML = `
        <button type="button" class="absolute top-2 right-2 text-red-500 hover:text-red-700 remove-session">
            <i class="fas fa-times"></i>
        </button>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul Sesi</label>
                <input type="text" name="sessions[${sessionCount}][title]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Judul sesi pembelajaran">
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                <input type="date" name="sessions[${sessionCount}][date]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Waktu</label>
                <input type="time" name="sessions[${sessionCount}][time]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                <input type="text" name="sessions[${sessionCount}][location]" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Lokasi sesi">
            </div>
        </div>
        <div class="mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Pertemuan</label>
                <input type="text" name="sessions[${sessionCount}][link]"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Link Gmeet / Zoom (dapat diisi nanti)">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
            <textarea name="sessions[${sessionCount}][keterangan]" rows="2"
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Keterangan tambahan (opsional)"></textarea>
        </div>
    `;

            container.appendChild(sessionDiv);
            sessionCount++;

            sessionDiv.querySelector('.remove-session').addEventListener('click', function() {
                sessionDiv.remove();
            });
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            const sessions = document.querySelectorAll('#sessionsContainer > div');
            if (sessions.length === 0) {
                console.log('No sessions added');
            }
        });
    </script>
@endsection
