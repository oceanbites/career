@extends('layouts.app')

@section('title', 'Daftar Kursus: ' . $course->title . ' - ITERA CDC')
@section('meta-description', 'Daftar kursus ' . $course->title . ' di ITERA Career Development Center')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12 mt-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">Pendaftaran Kursus</h3>
                        <p class="text-gray-600">{{ $course->title }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Form Pendaftaran</h3>
                    <p class="text-gray-600">Lengkapi informasi berikut untuk mendaftar kursus</p>
                </div>

                <form action="{{ route('courses.register', $course->id) }}" method="POST" class="space-y-8"
                    id="registrationForm">
                    @csrf

                    <div>
                        <label for="institution" class="block text-sm font-semibold text-gray-700 mb-3">
                            Asal Institusi *
                        </label>
                        <input type="text" id="institution" name="institution" value="{{ old('institution') }}" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300"
                            placeholder="Contoh: Institut Teknologi Sumatera, PT. ABC, Universitas XYZ">
                        @error('institution')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="institution_category" class="block text-sm font-semibold text-gray-700 mb-4">
                            Kategori *
                        </label>
                        <div class="grid md:grid-cols-2 gap-4">
                            @php
                                $categories = [
                                    'Mahasiswa' => ['icon' => 'graduation-cap', 'desc' => 'Mahasiswa aktif'],
                                    'Alumni' => ['icon' => 'users', 'desc' => 'Alumni'],
                                ];
                            @endphp

                            @foreach ($categories as $category => $data)
                                <label class="cursor-pointer">
                                    <input type="radio" name="institution_category" value="{{ $category }}"
                                        {{ old('institution_category') == $category ? 'checked' : '' }} required
                                        class="sr-only">
                                    <div
                                        class="border-2 border-gray-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-md hover:border-gray-300 category-option">
                                        <div class="text-center">
                                            <div class="text-2xl mb-3 text-gray-400 category-icon">
                                                <i class="fas fa-{{ $data['icon'] }}"></i>
                                            </div>
                                            <h3 class="font-semibold text-gray-900 mb-2">{{ $category }}</h3>
                                            <p class="text-sm text-gray-600">{{ $data['desc'] }}</p>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('institution_category')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                            Alamat Email
                        </label>
                        <input type="tel" id="email" name="email" value="{{ auth()->user()->email }}"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300"
                            placeholder="Contoh: 08123456789" readonly>
                        <p class="text-sm text-gray-500 mt-2">Alamat email saat ini
                        </p>
                        @error('email')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-3">
                            Nomor Telepon
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-2xl focus:border-primary focus:ring-0 transition-colors duration-300"
                            placeholder="Contoh: 08123456789" required>
                        <p class="text-sm text-gray-500 mt-2">Nomor telepon akan digunakan untuk komunikasi terkait kursus
                        </p>
                        @error('phone')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-primary mr-2"></i>
                            Ringkasan Kursus
                        </h3>
                        <div class="grid md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Kategori:</span>
                                        <span class="font-medium">{{ $course->category }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Kursus:</span>
                                        <span class="font-medium">{{ $course->title }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Instruktur:</span>
                                        <span class="font-medium">{{ $course->instructor }}</span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Durasi:</span>
                                        <span class="font-medium">{{ $course->duration }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Kapasitas:</span>
                                        <span
                                            class="font-medium">{{ $course->registrations->count() }}/{{ $course->quota }}
                                            peserta</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Mulai:</span>
                                        @php
                                            $startDate = $course->date
                                                ? \Carbon\Carbon::parse($course->date)
                                                : optional($course->sessions()->orderBy('date')->first())->date;
                                        @endphp

                                        <span class="font-medium">
                                            {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-6 border-t border-gray-100">
                        <button type="submit"
                            class="px-12 py-4 bg-primary text-white rounded-2xl font-bold text-lg hover:shadow-2xl hover:scale-[1.02] transition-all duration-300 flex items-center">
                            <i class="fas fa-rocket mr-3"></i>
                            Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 p-4 bg-gray-100 rounded-2xl">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                    <span>Informasi Anda akan dijaga kerahasiaan dan hanya digunakan untuk keperluan kursus ini</span>
                </div>
            </div>
        </div>
    </div>

    <div id="exitModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4"
        style="z-index: 9999;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tinggalkan Halaman?</h3>
                <p class="text-gray-600">Apakah Anda yakin ingin meninggalkan halaman pendaftaran? Data yang telah diisi
                    akan hilang.</p>
            </div>
            <div class="flex gap-3">
                <button type="button" id="cancelExit"
                    class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-colors duration-300">
                    Tetap di Halaman
                </button>
                <button type="button" id="confirmExit"
                    class="flex-1 px-4 py-3 bg-red-500 text-white rounded-xl font-semibold hover:bg-red-600 transition-colors duration-300">
                    Ya, Tinggalkan
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const categoryRadios = document.querySelectorAll('input[name="institution_category"]');
                const otherCategoryDiv = document.getElementById('other-category');
                const form = document.getElementById('registrationForm');
                const exitModal = document.getElementById('exitModal');
                const cancelExitBtn = document.getElementById('cancelExit');
                const confirmExitBtn = document.getElementById('confirmExit');

                let formChanged = false;
                let isSubmitting = false;
                let pendingNavigation = null;

                function closeModal() {
                    exitModal.classList.add('hidden');
                    pendingNavigation = null;
                }

                categoryRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        formChanged = true;

                        const selectedOption = this.closest('label').querySelector('.category-option');
                        const selectedIcon = this.closest('label').querySelector('.category-icon');

                        document.querySelectorAll('.category-option').forEach(option => {
                            option.classList.remove('border-primary', 'bg-blue-50');
                            option.classList.add('border-gray-200');
                        });
                        document.querySelectorAll('.category-icon').forEach(icon => {
                            icon.classList.remove('text-primary');
                            icon.classList.add('text-gray-400');
                        });

                        selectedOption.classList.remove('border-gray-200');
                        selectedOption.classList.add('border-primary', 'bg-blue-50');
                        selectedIcon.classList.remove('text-gray-400');
                        selectedIcon.classList.add('text-primary');

                        if (this.value === 'Lainnya') {
                            if (otherCategoryDiv) {
                                otherCategoryDiv.classList.remove('hidden');
                                const otherCategoryInput = document.getElementById('other_category');
                                if (otherCategoryInput) {
                                    otherCategoryInput.required = true;
                                }
                            }
                        } else {
                            if (otherCategoryDiv) {
                                otherCategoryDiv.classList.add('hidden');
                                const otherCategoryInput = document.getElementById('other_category');
                                if (otherCategoryInput) {
                                    otherCategoryInput.required = false;
                                    otherCategoryInput.value = '';
                                }
                            }
                        }
                    });
                });

                const checkedRadio = document.querySelector('input[name="institution_category"]:checked');
                if (checkedRadio) {
                    const event = new Event('change');
                    checkedRadio.dispatchEvent(event);
                }

                const formInputs = form.querySelectorAll(
                'input:not([type="hidden"]):not([readonly]), textarea, select');
                formInputs.forEach(input => {
                    input.addEventListener('input', function() {
                        formChanged = true;
                    });
                    input.addEventListener('change', function() {
                        formChanged = true;
                    });
                });

                form.addEventListener('submit', function() {
                    isSubmitting = true;
                    formChanged = false;
                });

                window.addEventListener('beforeunload', function(e) {
                    if (formChanged && !isSubmitting) {
                        e.preventDefault();
                        e.returnValue = '';
                        return '';
                    }
                });

                window.addEventListener('popstate', function(e) {
                    if (formChanged && !isSubmitting) {
                        history.pushState(null, '', window.location.href);
                        exitModal.classList.remove('hidden');
                        pendingNavigation = 'back';
                    }
                });

                document.addEventListener('click', function(e) {
                    const link = e.target.closest('a');
                    if (link && link.href && !link.href.startsWith('#') && !link.href.includes('javascript:') &&
                        formChanged && !isSubmitting) {
                        e.preventDefault();
                        e.stopPropagation();
                        pendingNavigation = link.href;
                        exitModal.classList.remove('hidden');
                    }
                }, true);

                cancelExitBtn.addEventListener('click', function() {
                    closeModal();
                });

                confirmExitBtn.addEventListener('click', function() {
                    formChanged = false;
                    isSubmitting = true;
                    closeModal();

                    if (pendingNavigation === 'back') {
                        window.history.back();
                    } else if (pendingNavigation) {
                        window.location.href = pendingNavigation;
                    }
                });

                exitModal.addEventListener('click', function(e) {
                    if (e.target === exitModal) {
                        closeModal();
                    }
                });

                history.pushState(null, '', window.location.href);
            });
        </script>
    @endpush
@endsection
