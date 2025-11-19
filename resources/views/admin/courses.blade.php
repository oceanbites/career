@extends('layouts.dashboard')

@section('page-title', 'Kelola Kursus')
@section('page-description', 'Manajemen dan monitoring kursus')

@section('dashboard-content')

    <div class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex-1 max-w-md">
                <form method="GET" action="{{ route('admin.courses') }}" class="flex gap-3">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kursus..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
                    </div>

                    <select name="status"
                        class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary">
                        <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>

                    <button type="submit"
                        class="bg-primary text-white px-4 py-2 rounded-xl hover:bg-primary-dark transition-colors">
                        Cari
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.courses.create') }}"
                    class="bg-primary text-white px-6 py-2 rounded-xl font-semibold hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i>Tambah Kursus
                </a>
            </div>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($courses as $course)
                <div
                    class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="relative h-48 bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                        @if ($course->image)
                            <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                                class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-book text-4xl text-primary/50"></i>
                        @endif

                        <div class="absolute top-4 right-4" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:bg-white transition-colors">
                                <i class="fas fa-ellipsis-v text-gray-600 text-sm"></i>
                            </button>

                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                class="absolute right-0 top-10 mt-1 w-40 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-10">
                                <a href="{{ route('admin.courses.edit', $course->id) }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                                    <i class="fas fa-edit mr-3 text-green-500"></i>Edit
                                </a>
                                <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus kursus ini?')" class="block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                                        <i class="fas fa-trash mr-3 text-red-500"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $course->status === 'aktif' ? 'bg-green-500 text-white' : 'bg-gray-500 text-white' }}">
                                {{ ucfirst($course->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ $course->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ $course->description ?? 'Deskripsi tidak tersedia' }}</p>

                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <div class="flex items-center">
                                    <i class="fas fa-users mr-1"></i>
                                    <span>{{ $course->registrations->count() }} peserta</span>
                                </div>

                                <div class="flex items-center">
                                    <i class="fas fa-user-tie mr-1"></i>
                                    <span>{{ $course->instructor }}</span>
                                </div>

                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="text-sm font-medium text-gray-600">Status:</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" {{ $course->status === 'aktif' ? 'checked' : '' }}
                                        onchange="toggleStatus({{ $course->id }}, this.checked)" class="sr-only peer">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                    </div>
                                    <span class="ml-3 text-sm font-medium text-gray-600">
                                        {{ $course->status === 'aktif' ? 'Aktif' : 'Selesai' }}
                                    </span>
                                </label>
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('admin.courses.participants', $course->id) }}"
                                    class="w-9 h-9 bg-green-100 text-green-600 rounded-lg flex items-center justify-center hover:bg-green-200 transition-colors"
                                    title="Detail Peserta">
                                    <i class="fas fa-users text-sm"></i>
                                </a>

                                <a href="{{ route('admin.courses.show', $course->id) }}"
                                    class="w-9 h-9 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-colors"
                                    title="Detail Kursus">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>

                                <a href="{{ route('admin.courses.evaluations', $course->id) }}"
                                    class="w-9 h-9 bg-orange-100 text-orange-600 rounded-lg flex items-center justify-center hover:bg-orange-200 transition-colors"
                                    title="Lihat Evaluasi">
                                    <i class="fas fa-comment-alt text-sm"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($courses->isEmpty())
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Kursus</h3>
                <p class="text-gray-500 mb-6">Tambahkan Kursus Sekarang</p>
            </div>
        @endif

        <div class="mt-12">
            {{ $courses->appends(request()->query())->links() }}
        </div>
    </div>
    <script>
        function toggleStatus(courseId, isActive) {
            const status = isActive ? 'aktif' : 'selesai';

            fetch(`/admin/courses/${courseId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal mengubah status kursus');
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                    location.reload();
                });
        }
    </script>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
