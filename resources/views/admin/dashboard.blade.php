@extends('layouts.dashboard')

@section('page-title', 'Admin Dashboard')
@section('page-description', 'Overview dan statistik sistem')

@section('dashboard-content')
<div class="space-y-4 sm:space-y-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
        <div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-2 sm:mb-3 lg:mb-4">
                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <i class="fas fa-book text-white text-xs sm:text-sm lg:text-lg"></i>
                </div>
            </div>
            <h3 class="text-lg sm:text-xl lg:text-3xl font-bold text-gray-800 mb-1">{{ $totalCourses }}</h3>
            <p class="text-gray-600 font-medium text-xs sm:text-sm lg:text-base">Total Kursus</p>
        </div>

        <div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-2 sm:mb-3 lg:mb-4">
                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-xs sm:text-sm lg:text-lg"></i>
                </div>
            </div>
            <h3 class="text-lg sm:text-xl lg:text-3xl font-bold text-gray-800 mb-1">{{ $totalStudents }}</h3>
            <p class="text-gray-600 font-medium text-xs sm:text-sm lg:text-base">Total Peserta</p>
        </div>

        <div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-2 sm:mb-3 lg:mb-4">
                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <i class="fas fa-play text-white text-xs sm:text-sm lg:text-lg"></i>
                </div>
            </div>
            <h3 class="text-lg sm:text-xl lg:text-3xl font-bold text-gray-800 mb-1">{{ $ongoingCourses }}</h3>
            <p class="text-gray-600 font-medium text-xs sm:text-sm lg:text-base">Kursus Berjalan</p>
        </div>

        <div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-4 lg:p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-2 sm:mb-3 lg:mb-4">
                <div class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <i class="fas fa-certificate text-white text-xs sm:text-sm lg:text-lg"></i>
                </div>
            </div>
            <h3 class="text-lg sm:text-xl lg:text-3xl font-bold text-gray-800 mb-1">{{ $totalCourses - $ongoingCourses }}</h3>
            <p class="text-gray-600 font-medium text-xs sm:text-sm lg:text-base">Kursus Selesai</p>
        </div>
    </div>

    <div class="grid gap-4 sm:gap-6 lg:grid-cols-2">
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-3 sm:p-4 lg:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4 lg:mb-6">
                <h3 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800">Kursus Terbaru</h3>
                <a href="{{ route('admin.courses') }}" class="text-primary hover:text-primary-dark font-medium text-xs sm:text-sm">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-2 sm:space-y-3 lg:space-y-4">
                @foreach ($courses->take(5) as $course)
                <div class="flex items-center space-x-2 sm:space-x-3 lg:space-x-4 p-2 sm:p-3 rounded-lg sm:rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 bg-accent rounded-md sm:rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-book text-white text-xs lg:text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 truncate text-xs sm:text-sm lg:text-base">{{ $course->title }}</p>
                        <p class="text-xs lg:text-sm text-gray-500">{{ $course->registrations->count() ?? 0 }} peserta</p>
                    </div>
                    <span class="px-1.5 sm:px-2 lg:px-3 py-0.5 sm:py-1 rounded-full text-xs font-medium {{ $course->status === 'aktif' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($course->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-3 sm:p-4 lg:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4 lg:mb-6">
                <h3 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800">Pendaftaran Terbaru</h3>
            </div>
            <div class="space-y-2 sm:space-y-3 lg:space-y-4">
                @forelse($recentRegistrations as $registration)
                <div class="flex items-start space-x-2 sm:space-x-3 lg:space-x-4">
                    <div class="w-6 h-6 sm:w-8 sm:h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-plus text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 text-xs sm:text-sm lg:text-base truncate">{{ $registration->user->name }}</p>
                        <p class="text-xs lg:text-sm text-gray-600 truncate">mendaftar {{ $registration->course->title }}</p>
                        <p class="text-xs text-gray-500">{{ $registration->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <p class="text-gray-500 text-xs sm:text-sm">Belum ada pendaftaran terbaru</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection