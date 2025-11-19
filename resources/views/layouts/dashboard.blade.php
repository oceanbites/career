@extends('layouts.app')

@section('content')
 
    <div class="min-h-screen bg-gray-50" x-data="{ currentTab: '{{ request()->route()->getName() ?? 'dashboard' }}' }">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
            <div class="mb-8">
                <h3 class="text-3xl font-bold text-primary mb-2">
                    @yield('page-title', 'Dashboard')
                </h3>
                <div class="text-base text-gray-500 italic tracking-wide border-l-4 border-primary pl-3">
                    @yield('page-description', 'Selamat datang di dashboard Anda')
                </div>
            </div>

            <div class="hidden md:block mb-8">
                <div class="bg-white rounded-2xl shadow-lg p-1 inline-flex">
                    <a href="{{ auth()->user()->role === 'peserta' ? route('user.dashboard') : route('admin.dashboard') }}"
                        class="px-6 py-3 rounded-xl font-medium transition-all duration-300 flex items-center {{ request()->routeIs(auth()->user()->role === 'peserta' ? 'user.dashboard' : 'admin.dashboard') ? 'bg-primary text-white shadow-md' : 'text-gray-600 hover:text-primary' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.courses') }}"
                            class="px-6 py-3 rounded-xl font-medium transition-all duration-300 flex items-center {{ request()->routeIs('admin.courses*') ? 'bg-primary text-white shadow-md text-white' : 'text-gray-600 hover:text-primary' }}">
                            <i class="fas fa-cogs mr-2"></i>Kelola Kursus
                        </a>
                    @else
                        <a href="{{ route('user.courses') }}"
                            class="px-6 py-3 rounded-xl font-medium transition-all duration-300 flex items-center {{ request()->routeIs('user.courses*') ? 'bg-primary text-white shadow-md' : 'text-gray-600 hover:text-primary' }}">
                            <i class="fas fa-book mr-2"></i>
                            Kursus Saya
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}"
                        class="px-6 py-3 rounded-xl font-medium transition-all duration-300 flex items-center {{ request()->routeIs('profile*') ? 'bg-primary text-white shadow-md' : 'text-gray-600 hover:text-primary' }}">
                        <i class="fas fa-user mr-2"></i>Profile
                    </a>

                </div>
            </div>

            <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500 mb-6">
                <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard') }}"
                    class="transition duration-300 {{ request()->routeIs(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard') ? 'text-primary font-medium' : 'hover:text-primary text-gray-500' }}">
                    Dashboard
                </a>

                @if (!request()->routeIs(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'))
                    <i class="fas fa-chevron-right mx-2 text-gray-400"></i>
                    <span class="text-primary font-medium">@yield('page-title')</span>
                @endif
            </div>

            <main class="pb-20 md:pb-8">
                @yield('dashboard-content')
            </main>
        </div>

        <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-2xl z-40">
            <div class="grid grid-cols-3 h-16">
                <a href="{{ auth()->user()->role === 'peserta' ? route('user.dashboard') : route('admin.dashboard') }}"
                    class="flex flex-col items-center justify-center space-y-1 transition-all duration-300 {{ request()->routeIs(auth()->user()->role === 'peserta' ? 'user.dashboard' : 'admin.dashboard') ? 'text-primary bg-accent/30' : 'text-gray-400' }}">
                    <i class="fas fa-tachometer-alt text-lg"></i>
                    <span class="text-xs font-medium">Dashboard</span>
                </a>


                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.courses') }}"
                        class="flex flex-col items-center justify-center space-y-1 transition-all duration-300 {{ request()->routeIs('admin.courses*') ? 'text-primary bg-accent/30' : 'text-gray-400' }}">
                        <i class="fas fa-cogs text-lg"></i>
                        <span class="text-xs font-medium">Kelola Kursus</span>
                    </a>
                @else
                    <a href="{{ route('user.courses') }}"
                        class="flex flex-col items-center justify-center space-y-1 transition-all duration-300 {{ request()->routeIs('user.courses*') ? 'text-primary bg-accent/30' : 'text-gray-400' }}">
                        <i class="fas fa-book text-lg"></i>
                        <span class="text-xs font-medium">Kursus Saya</span>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}"
                    class="flex flex-col items-center justify-center space-y-1 transition-all duration-300 {{ request()->routeIs('profile*') ? 'text-primary bg-accent/30' : 'text-gray-400' }}">
                    <i class="fas fa-user text-lg"></i>
                    <span class="text-xs font-medium">Profile</span>
                </a>

            </div>
        </nav>

        <div x-show="showFab" @click="showFab = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            class="md:hidden fixed inset-0 bg-black/20 z-20"></div>
    </div>
@endsection
