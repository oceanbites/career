@extends('layouts.app')

@section('title', 'Register - ITERA Career Development Center')
@section('meta-description', 'Daftar akun ITERA Career Development Center untuk mengakses kursus dan sertifikat')

@section('content')
    <div class="min-h-screen flex" x-data="{
        showPassword: false,
        showPasswordConfirmation: false,
        loading: false
    }">

        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden min-h-screen">
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat"
                style="background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2671&q=80');">
            </div>

            <div class="absolute inset-0 bg-gradient-to-br from-blue-800/60 via-blue-500/60 to-blue-300/60"></div>

            <div class="absolute inset-0">
                <div class="absolute top-10 left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-20 right-20 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 left-1/3 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
            </div>

            <div class="relative z-10 flex flex-col justify-center items-center text-center text-white p-12 mt-10">
                <div class="max-w-lg mx-auto">
                    <div class="mb-12">
                        <div
                            class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl mx-auto mb-6 flex items-center justify-center border border-white/30">
                            <i class="fas fa-graduation-cap text-4xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-bold mb-2">ITERA CDC</h3>
                        <p class="text-white/80 text-lg">Career Development Center</p>
                    </div>
                    <div class="space-y-8">
                        <h3 class="text-3xl font-bold leading-tight">
                            Mulai Perjalanan Karir Anda
                        </h3>
                        <p class="text-white/90 text-lg leading-relaxed">
                            Bergabunglah dengan komunitas profesional dan akses program sertifikasi yang diakui industri
                        </p>

                        <div class="grid grid-cols-1 gap-6 mt-12">
                            <div
                                class="flex items-center space-x-4 bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div
                                    class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-certificate text-white text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <h3 class="font-semibold text-lg">Sertifikat Terakreditasi</h3>
                                    <p class="text-white/80 text-sm">Diakui industri dan meningkatkan nilai kompetitif</p>
                                </div>
                            </div>

                            <div
                                class="flex items-center space-x-4 bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div
                                    class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-users text-white text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <h3 class="font-semibold text-lg">Mentorship Personal</h3>
                                    <p class="text-white/80 text-sm">Bimbingan langsung dari praktisi berpengalaman</p>
                                </div>
                            </div>

                            <div
                                class="flex items-center space-x-4 bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div
                                    class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-laptop-code text-white text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <h3 class="font-semibold text-lg">Pembelajaran Praktis</h3>
                                    <p class="text-white/80 text-sm">Hands-on learning dengan project nyata</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black/30 to-transparent"></div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12 bg-gray-50 mt-20">
            <div class="w-full max-w-md">
                <div class="lg:hidden text-center mb-8">
                    <div class="w-16 h-16 gradient-bg rounded-2xl mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primary mb-2">Bergabung dengan Kami!</h3>
                    <p class="text-gray-600">Daftar akun ITERA CDC Anda</p>
                </div>

                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
                    <div class="hidden lg:block mb-8">
                        <h3 class="text-3xl font-bold text-primary mb-2">Bergabung dengan Kami!</h3>
                        <p class="text-gray-600">Daftar akun ITERA CDC Anda</p>
                    </div>

                    <div class="mb-6">
                        <a href="{{ route('google.login') }}"
                            class="w-full bg-white border-2 border-gray-200 text-gray-700 py-4 px-6 rounded-2xl font-semibold hover:border-primary hover:shadow-lg transition-all duration-300 flex items-center justify-center group">
                            <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                                <path fill="#4285F4"
                                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                                <path fill="#34A853"
                                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                                <path fill="#FBBC05"
                                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                                <path fill="#EA4335"
                                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                            </svg>
                            Daftar dengan Google
                        </a>
                    </div>

                    <div class="relative flex items-center my-6">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="flex-shrink-0 px-4 text-gray-400 text-sm font-medium">atau daftar dengan email</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>

                    <form action="{{ route('register') }}" method="POST" @submit="loading = true">
                        @csrf
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                                <div class="relative">
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                        autocomplete="name"
                                        class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300 @error('name') border-red-300 @enderror"
                                        placeholder="Masukkan nama lengkap Anda">
                                    <i
                                        class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-sm flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-semibold text-gray-700">Email
                                    Address</label>
                                <div class="relative">
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                        autocomplete="email"
                                        class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300 @error('email') border-red-300 @enderror"
                                        placeholder="your.email@domain.com">
                                    <i
                                        class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-sm flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                                <div class="relative">
                                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                        required autocomplete="new-password"
                                        class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300 @error('password') border-red-300 @enderror"
                                        placeholder="Minimal 8 karakter">
                                    <i
                                        class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <button type="button" @click="showPassword = !showPassword"
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation"
                                    class="block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                                <div class="relative">
                                    <input :type="showPasswordConfirmation ? 'text' : 'password'"
                                        id="password_confirmation" name="password_confirmation" required
                                        autocomplete="new-password"
                                        class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300"
                                        placeholder="Ulangi password Anda">
                                    <i
                                        class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation"
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                        <i :class="showPasswordConfirmation ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" :disabled="loading"
                                :class="loading ? 'bg-gray-400 cursor-not-allowed' :
                                    'bg-primary hover:shadow-2xl hover:scale-[1.02]'"
                                class="w-full text-white py-4 px-6 rounded-2xl font-bold text-lg transition-all duration-300 flex items-center justify-center">
                                <span x-show="!loading">Daftar Akun</span>
                                <span x-show="loading" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    Mendaftar...
                                </span>
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-8 pt-6 border-t border-gray-100">
                        <p class="text-gray-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}"
                                class="font-bold text-secondary hover:text-primary transition-colors duration-300">
                                Masuk sekarang
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div class="fixed top-0 right-4 mt-4 bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg z-[9999]"
            x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <span>{{ session('status') }}</span>
                <button @click="show = false" class="ml-4 text-white/80 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="fixed top-0 right-4 mt-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg z-[9999]"
            x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="ml-4 text-white/80 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="fixed top-0 right-4 mt-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg z-[9999]"
            x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <span>
                    @foreach ($errors->all() as $error)
                        {{ $error }}@if (!$loop->last)
                            <br>
                        @endif
                    @endforeach
                </span>
                <button @click="show = false" class="ml-4 text-white/80 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input[type="text"]');
            if (firstInput) {
                firstInput.focus();
            }

            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                    const form = document.querySelector('form');
                    if (form) {
                        form.submit();
                    }
                }
            });
        });
    </script>
@endpush
