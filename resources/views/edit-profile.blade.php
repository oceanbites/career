@extends('layouts.dashboard')

@section('page-title', 'Edit Profil')
@section('page-description', 'Kelola informasi akun dan keamanan')

@section('dashboard-content')
    <div class="min-h-screen bg-gray-50 py-4 sm:py-8">
        <div class="max-w-4xl mx-auto px-2 sm:px-4 lg:px-8 space-y-4 sm:space-y-6">

            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6">
                <div class="flex items-center space-x-3 sm:space-x-4 mb-6 sm:mb-8">
                    <div
                        class="w-12 h-12 sm:w-16 sm:h-16 bg-primary rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user text-white text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Edit Profil</h3>
                        <p class="text-sm sm:text-base text-gray-600">Perbarui informasi pribadi Anda</p>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4 sm:space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2 sm:mb-3">
                            Nama Lengkap *
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300 text-sm sm:text-base"
                            placeholder="Masukkan nama lengkap">
                        @error('name')
                            <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2 sm:mb-3">
                            Alamat Email *
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                            required
                            class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300 text-sm sm:text-base"
                            placeholder="nama@example.com">
                        @error('email')
                            <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-xl sm:rounded-2xl p-4 sm:p-6">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mr-2 sm:mr-3 mt-1 flex-shrink-0"></i>
                            <div>
                                <p class="font-bold text-gray-900 mb-2 text-sm sm:text-base">Informasi Penting:</p>
                                <ul class="text-xs sm:text-sm text-gray-700 space-y-1">
                                    <li>• Email akan digunakan untuk login dan komunikasi</li>
                                    <li>• Pastikan email yang digunakan masih aktif</li>
                                    <li>• Perubahan email memerlukan verifikasi ulang</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end pt-4 sm:pt-6 border-t border-gray-100">
                        <button type="submit"
                            class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-primary text-white rounded-xl sm:rounded-2xl font-bold text-sm sm:text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-save mr-2 sm:mr-3"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6">
                <div class="flex items-center space-x-3 sm:space-x-4 mb-6 sm:mb-8">
                    <div
                        class="w-12 h-12 sm:w-16 sm:h-16 bg-accent rounded-xl sm:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-lock text-white text-lg sm:text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">Ubah Password</h3>
                        <p class="text-sm sm:text-base text-gray-600">Perbarui password untuk keamanan akun</p>
                    </div>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4 sm:space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2 sm:mb-3">
                            Password Saat Ini *
                        </label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password" required
                                class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-red-500 focus:ring-0 transition-colors duration-300 text-sm sm:text-base pr-10 sm:pr-12"
                                placeholder="Masukkan password saat ini">
                            <button type="button" onclick="togglePassword('current_password')"
                                class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="current_password-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2 sm:mb-3">
                            Password Baru *
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-red-500 focus:ring-0 transition-colors duration-300 text-sm sm:text-base pr-10 sm:pr-12"
                                placeholder="Masukkan password baru" oninput="validatePassword()">
                            <button type="button" onclick="togglePassword('password')"
                                class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="password-eye"></i>
                            </button>
                        </div>
                        <div id="password-strength" class="mt-2 text-xs sm:text-sm space-y-1">
                            <div class="flex items-center">
                                <i class="fas fa-times text-red-500 mr-2" id="length-icon"></i>
                                <span id="length-text" class="text-red-500">Minimal 8 karakter</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-times text-red-500 mr-2" id="lowercase-icon"></i>
                                <span id="lowercase-text" class="text-red-500">Huruf kecil (a-z)</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-times text-red-500 mr-2" id="uppercase-icon"></i>
                                <span id="uppercase-text" class="text-red-500">Huruf besar (A-Z)</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-times text-red-500 mr-2" id="number-icon"></i>
                                <span id="number-text" class="text-red-500">Angka (0-9)</span>
                            </div>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs sm:text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2 flex-shrink-0"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2 sm:mb-3">
                            Konfirmasi Password Baru *
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full px-3 sm:px-4 py-3 border-2 border-gray-200 rounded-xl sm:rounded-2xl focus:border-red-500 focus:ring-0 transition-colors duration-300 text-sm sm:text-base pr-10 sm:pr-12"
                                placeholder="Ulangi password baru" oninput="validatePasswordMatch()">
                            <button type="button" onclick="togglePassword('password_confirmation')"
                                class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600"
                                    id="password_confirmation-eye"></i>
                            </button>
                        </div>
                        <div id="password-match" class="mt-2 text-xs sm:text-sm hidden">
                            <div class="flex items-center">
                                <i class="fas fa-times text-red-500 mr-2" id="match-icon"></i>
                                <span id="match-text" class="text-red-500">Password tidak cocok</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl sm:rounded-2xl p-4 sm:p-6">
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-amber-500 mr-2 sm:mr-3 mt-1 flex-shrink-0"></i>
                            <div>
                                <p class="font-bold text-gray-900 mb-2 text-sm sm:text-base">Keamanan Password:</p>
                                <ul class="text-xs sm:text-sm text-gray-700 space-y-1">
                                    <li>• Minimal 8 karakter</li>
                                    <li>• Kombinasi huruf besar, kecil, dan angka</li>
                                    <li>• Hindari password yang mudah ditebak</li>
                                    <li>• Jangan bagikan password kepada siapapun</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end pt-4 sm:pt-6 border-t border-gray-100">
                        <button type="submit"
                            class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-accent text-white rounded-xl sm:rounded-2xl font-bold text-sm sm:text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-key mr-2 sm:mr-3"></i>
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-4 sm:mt-6 p-3 sm:p-4 bg-gray-100 rounded-xl sm:rounded-2xl">
                <div class="flex items-start text-xs sm:text-sm text-gray-600">
                    <i class="fas fa-info-circle text-blue-500 mr-2 flex-shrink-0 mt-0.5"></i>
                    <span>Pastikan informasi yang dimasukkan sudah benar</span>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword(fieldId) {
                const passwordField = document.getElementById(fieldId);
                const eyeIcon = document.getElementById(fieldId + '-eye');

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            }

            function validatePassword() {
                const password = document.getElementById('password').value;

                const lengthValid = password.length >= 8;
                const lowercaseValid = /[a-z]/.test(password);
                const uppercaseValid = /[A-Z]/.test(password);
                const numberValid = /\d/.test(password);

                updateValidationIcon('length', lengthValid);
                updateValidationIcon('lowercase', lowercaseValid);
                updateValidationIcon('uppercase', uppercaseValid);
                updateValidationIcon('number', numberValid);

                validatePasswordMatch();
            }

            function validatePasswordMatch() {
                const password = document.getElementById('password').value;
                const confirmation = document.getElementById('password_confirmation').value;
                const matchDiv = document.getElementById('password-match');

                if (confirmation.length > 0) {
                    matchDiv.classList.remove('hidden');
                    const isMatch = password === confirmation;
                    updateValidationIcon('match', isMatch);
                } else {
                    matchDiv.classList.add('hidden');
                }
            }

            function updateValidationIcon(type, isValid) {
                const icon = document.getElementById(type + '-icon');
                const text = document.getElementById(type + '-text');

                if (isValid) {
                    icon.classList.remove('fa-times', 'text-red-500');
                    icon.classList.add('fa-check', 'text-green-500');
                    text.classList.remove('text-red-500');
                    text.classList.add('text-green-500');
                } else {
                    icon.classList.remove('fa-check', 'text-green-500');
                    icon.classList.add('fa-times', 'text-red-500');
                    text.classList.remove('text-green-500');
                    text.classList.add('text-red-500');
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                const passwordForm = document.querySelector('form[action="{{ route('profile.password.update') }}"]');
                passwordForm.addEventListener('submit', function(e) {
                    const password = document.getElementById('password').value;
                    const confirmation = document.getElementById('password_confirmation').value;
                    const currentPassword = document.getElementById('current_password').value;

                    if (password === currentPassword) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Password Sama!',
                            text: 'Password baru tidak boleh sama dengan password lama',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }

                    const lengthValid = password.length >= 8;
                    const lowercaseValid = /[a-z]/.test(password);
                    const uppercaseValid = /[A-Z]/.test(password);
                    const numberValid = /\d/.test(password);
                    const matchValid = password === confirmation;

                    if (!lengthValid || !lowercaseValid || !uppercaseValid || !numberValid || !matchValid) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Password Tidak Valid!',
                            text: 'Pastikan semua kriteria password terpenuhi',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
        </script>
    @endpush

@endsection
