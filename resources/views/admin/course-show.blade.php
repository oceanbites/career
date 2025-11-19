@extends('layouts.dashboard')

@section('page-title', $course->title)
@section('page-description', 'Detail Kursus dan Generate QR')

@section('dashboard-content')
    <div class="min-h-screen bg-gray-50 px-2 sm:px-4 lg:px-8">
        <div class="mb-4 sm:mb-6">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100 p-3 sm:p-6 max-w-6xl mx-auto">
                <div class="mb-4">
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 bg-accent rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-book text-white text-sm sm:text-base"></i>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="text-base sm:text-lg md:text-2xl font-bold text-gray-900 break-words mb-1">
                                    {{ $course->title }}
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600 mb-2">{{ $course->category }}</p>
                                <p class="flex items-center text-xs sm:text-sm text-gray-600">
                                    <i class="fas fa-calendar-day text-blue-500 mr-2"></i>
                                    Deadline:
                                    <span class="ml-1 font-semibold text-gray-900">
                                        {{ \Carbon\Carbon::parse($course->registration_deadline)->format('d M Y') }}
                                    </span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0 self-start sm:self-auto">
                                <span
                                    class="px-2 sm:px-3 py-1 text-xs font-semibold rounded-full {{ $course->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </div>
                        </div>

                        @php
                            $now = now();
                            $courseDate = \Carbon\Carbon::parse($course->date)->format('Y-m-d');
                            $courseTime = \Carbon\Carbon::parse($course->time)->format('H:i:s');
                            $courseDateTime = \Carbon\Carbon::parse($courseDate . ' ' . $courseTime);
                            $start = $courseDateTime->copy();
                            $end = $courseDateTime->copy()->addHours(2);
                            $thirtyHoursBefore = $courseDateTime->copy()->subHours(30);

                            $isActive = $now->between($start, $end);
                            $canInputLink =
                                $now->greaterThanOrEqualTo($thirtyHoursBefore) && $now->lessThanOrEqualTo($end);
                            $canShowLink = $now->greaterThanOrEqualTo($thirtyHoursBefore) && $now->lessThanOrEqualTo($end);
                        @endphp

                        @if (!$course->sessions || $course->sessions->count() === 0)
                            <div class="flex flex-wrap gap-2">
                                @if ($isActive)
                                    <button data-course-id="{{ $course->id }}" data-course-title="{{ $course->title }}"
                                        class="qr-btn bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-3 sm:px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center gap-2 text-xs sm:text-sm font-medium">
                                        <i class="fas fa-qrcode"></i>
                                        <span>QR Kursus</span>
                                    </button>
                                @endif

                                @if ($canInputLink)
                                    <button data-modal-course-id="{{ $course->id }}"
                                        data-modal-course-title="{{ $course->title }}"
                                        class="course-link-modal-btn bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-3 sm:px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center gap-2 text-xs sm:text-sm font-medium">
                                        <i class="fas fa-link"></i>
                                        <span>Input Link</span>
                                    </button>
                                @endif

                                @if ($canShowLink && $course->link)
                                    <a href="{{ $course->link }}" target="_blank"
                                        class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-3 sm:px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center gap-2 text-xs sm:text-sm font-medium">
                                        <i class="fas fa-video"></i>
                                        <span>Join Meeting</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div id="courseLinkModal"
                    class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-gray-900">Input Meeting Link</h3>
                                <button id="closeCourseModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-1">Course:</p>
                                <p id="modalCourseTitle" class="text-base font-semibold text-gray-900 break-words"></p>
                            </div>

                            <form id="courseLinkForm" class="space-y-4">
                                <div>
                                    <label for="courseMeetingLink" class="block text-sm font-medium text-gray-700 mb-2">
                                        Meeting Link
                                    </label>
                                    <input type="url" id="courseMeetingLink" name="link" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        placeholder="https://zoom.us/j/...">
                                </div>

                                <div class="flex gap-3">
                                    <button type="button" id="courseCancelBtn"
                                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all font-medium">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:shadow-lg transition-all font-medium">
                                        Save Link
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>



                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-2 sm:gap-4 mb-4 sm:mb-6">
                    <div
                        class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs sm:text-sm text-gray-600">Peserta</p>
                            <p class="text-sm sm:text-xl font-bold text-gray-900 truncate">
                                {{ $course->registrations->count() }}/{{ $course->quota }}
                            </p>
                        </div>
                        <i
                            class="fas fa-users text-primary text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                    </div>

                    <div
                        class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs sm:text-sm text-gray-600">Sesi</p>
                            <p class="text-sm sm:text-xl font-bold text-gray-900">
                                {{ $course->sessions ? $course->sessions->count() : 0 }}</p>
                        </div>
                        <i
                            class="fas fa-calendar text-secondary text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                    </div>

                    <div
                        class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs sm:text-sm text-gray-600">Durasi</p>
                            <p class="text-sm sm:text-lg font-bold text-gray-900 truncate">{{ $course->duration }}</p>
                        </div>
                        <i
                            class="fas fa-clock text-accent text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                    </div>

                    <div
                        class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs sm:text-sm text-gray-600">Instruktur</p>
                            <p class="text-xs sm:text-sm font-bold text-gray-900 break-words line-clamp-2">
                                {{ $course->instructor }}</p>
                        </div>
                        <i
                            class="fas fa-user-tie text-primary text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                    </div>



                    @if ($course->date)
                        <div
                            class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm text-gray-600">Tanggal</p>
                                <p class="text-xs sm:text-sm font-bold text-gray-900">
                                    {{ \Carbon\Carbon::parse($course->date)->format('d M Y') }}
                                </p>
                            </div>
                            <i
                                class="fas fa-calendar-day text-blue-500 text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                        </div>
                    @endif

                    @if ($course->time)
                        <div
                            class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm text-gray-600">Waktu</p>
                                <p class="text-xs sm:text-sm font-bold text-gray-900">
                                    {{ \Carbon\Carbon::parse($course->time)->format('H:i') }}
                                </p>
                            </div>
                            <i
                                class="fas fa-clock text-purple-500 text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                        </div>
                    @endif

                    @if ($course->location)
                        <div
                            class="bg-gray-50 rounded-lg p-2 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between col-span-2">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm text-gray-600">Lokasi</p>
                                <p class="text-xs sm:text-sm font-bold text-gray-900 break-words line-clamp-2">
                                    {{ $course->location }}</p>
                            </div>
                            <i
                                class="fas fa-map-marker-alt text-green-500 text-sm sm:text-xl flex-shrink-0 mt-1 sm:mt-0 sm:ml-2 hidden sm:block"></i>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col lg:flex-row gap-3 sm:gap-6">
                    <div class="flex-1 bg-gray-50 rounded-lg p-3 sm:p-4">
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm sm:text-base">Deskripsi</h3>
                        <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">{{ $course->description }}</p>
                    </div>

                    @if ($course->requirements)
                        <div class="flex-1 bg-gray-50 rounded-lg p-3 sm:p-4">
                            <h3 class="font-semibold text-gray-800 mb-2 text-sm sm:text-base">Persyaratan Khusus</h3>
                            <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">{{ $course->requirements }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="max-w-6xl mx-auto pb-4 sm:pb-6">
            <div class="flex items-center justify-between mb-4 sm:mb-6 px-1">
                <h3 class="text-base sm:text-lg md:text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-calendar-week text-primary mr-2 sm:mr-3 text-sm sm:text-base"></i>
                    Sesi Kursus
                </h3>
            </div>

            @if ($course->sessions && $course->sessions->count() > 0)
                <div class="space-y-4">
                    @foreach ($course->sessions as $index => $session)
                        @php
                            $now = now();
                            $sessionDate = \Carbon\Carbon::parse($session->date)->format('Y-m-d');
                            $sessionTime = \Carbon\Carbon::parse($session->time)->format('H:i:s');
                            $sessionDateTime = \Carbon\Carbon::parse($sessionDate . ' ' . $sessionTime);
                            $start = $sessionDateTime->copy();
                            $end = $sessionDateTime->copy()->addHours(2);
                            $thirtyMinutesBefore = $sessionDateTime->copy()->subMinutes(30);
                            $thirtyHoursBefore = $sessionDateTime->copy()->subHours(30);

                            $isActive = $now->between($thirtyMinutesBefore, $end);
                            $canInputLink =
                                $now->greaterThanOrEqualTo($thirtyHoursBefore) && $now->lessThanOrEqualTo($end);
                            $canShowLink = $now->between($start, $end);
                        @endphp

                        <div
                            class="bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300">
                            <div class="p-4 sm:p-6">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center text-white font-bold text-lg sm:text-xl">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3
                                            class="text-base sm:text-lg md:text-xl font-bold text-gray-900 mb-3 break-words">
                                            {{ $session->title }}
                                        </h3>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-4 mb-3">
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-calendar text-primary text-sm"></i>
                                                <span
                                                    class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-clock text-secondary text-sm"></i>
                                                <span
                                                    class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($session->time)->format('H:i') }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-start gap-2 mb-3">
                                            <i class="fas fa-map-marker-alt text-accent text-sm mt-0.5 flex-shrink-0"></i>
                                            <span
                                                class="text-sm text-gray-600 break-words">{{ $session->location }}</span>
                                        </div>

                                        @if ($session->keterangan)
                                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                                <p class="text-sm text-gray-700 break-words">{{ $session->keterangan }}
                                                </p>
                                            </div>
                                        @endif

                                        <div class="flex flex-wrap gap-2">
                                            @if ($isActive)
                                                <button data-session-id="{{ $session->id }}"
                                                    data-session-title="{{ $session->title }}"
                                                    data-course-id="{{ $course->id }}"
                                                    class="qr-btn bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center gap-2 text-sm font-medium">
                                                    <i class="fas fa-qrcode"></i>
                                                    <span>QR Code</span>
                                                </button>
                                            @endif

                                            @if ($canInputLink)
                                                <button data-modal-session-id="{{ $session->id }}"
                                                    data-modal-session-title="{{ $session->title }}"
                                                    class="link-modal-btn bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center gap-2 text-sm font-medium">
                                                    <i class="fas fa-link"></i>
                                                    <span>Input Link</span>
                                                </button>
                                            @endif

                                            @if ($canShowLink && $session->link)
                                                <a href="{{ $session->link }}" target="_blank"
                                                    class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 flex items-center gap-2 text-sm font-medium">
                                                    <i class="fas fa-video"></i>
                                                    <span>Join Meeting</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="linkModal"
                    class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-900">Input Meeting Link</h3>
                                <button id="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-1">Session:</p>
                                <p id="modalSessionTitle" class="text-base font-semibold text-gray-900"></p>
                            </div>

                            <form id="linkForm" class="space-y-4">
                                <div>
                                    <label for="meetingLink" class="block text-sm font-medium text-gray-700 mb-2">
                                        Meeting Link
                                    </label>
                                    <input type="url" id="meetingLink" name="link" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        placeholder="https://zoom.us/j/...">
                                </div>

                                <div class="flex gap-3">
                                    <button type="button" id="cancelBtn"
                                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all font-medium">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:shadow-lg transition-all font-medium">
                                        Save Link
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8 sm:py-16 bg-white rounded-xl sm:rounded-2xl shadow-lg border border-gray-100">
                    <div
                        class="w-12 h-12 sm:w-16 sm:h-16 md:w-24 md:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-6">
                        <i class="fas fa-calendar-times text-gray-400 text-lg sm:text-2xl md:text-3xl"></i>
                    </div>
                    <h3 class="text-sm sm:text-lg md:text-xl font-semibold text-gray-600 mb-1 sm:mb-2">Belum Ada Sesi
                        Terjadwal</h3>
                    <p class="text-gray-500 text-xs sm:text-sm md:text-base mb-3 sm:mb-6 px-4">Gunakan QR Code di atas
                        untuk
                        absensi kursus secara umum</p>
                </div>
            @endif

        </div>
    </div>

    <div id="qrModal"
        class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-xl sm:rounded-2xl max-w-sm sm:max-w-md w-full mx-2 sm:mx-4 relative">
            <div class="flex items-center justify-between p-3 sm:p-4 border-b border-gray-200">
                <h3 class="text-base sm:text-lg font-semibold text-gray-900">QR Code Absensi</h3>
                <button onclick="closeQRModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                    <i class="fas fa-times text-lg sm:text-xl"></i>
                </button>
            </div>

            <div class="p-4 sm:p-6 text-center">
                <div id="sessionTitle" class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4 break-words"></div>

                <div
                    class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 mb-3 sm:mb-4 flex flex-col items-center space-y-3">
                    <img id="qrImage" class="w-64 h-64 object-contain border rounded" alt="QR Code Absensi">
                    <button id="downloadQRBtn"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-medium px-3 sm:px-4 py-2 rounded-lg transition">
                        Download QR
                    </button>
                </div>

                <div class="text-xs text-gray-500">
                    Download dan Bagikan QR Code ini untuk absensi
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const courseModal = document.getElementById('courseLinkModal');
            const closeCourseModal = document.getElementById('closeCourseModal');
            const courseCancelBtn = document.getElementById('courseCancelBtn');
            const courseLinkForm = document.getElementById('courseLinkForm');
            const modalCourseTitle = document.getElementById('modalCourseTitle');
            const courseMeetingLinkInput = document.getElementById('courseMeetingLink');
            let currentCourseId = null;

            document.querySelectorAll('.course-link-modal-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentCourseId = this.dataset.modalCourseId;
                    const courseTitle = this.dataset.modalCourseTitle;

                    modalCourseTitle.textContent = courseTitle;
                    courseMeetingLinkInput.value = '';

                    courseModal.classList.remove('hidden');
                });
            });

            function hideCourseModal() {
                courseModal.classList.add('hidden');
            }

            closeCourseModal.addEventListener('click', hideCourseModal);
            courseCancelBtn.addEventListener('click', hideCourseModal);

            courseModal.addEventListener('click', function(e) {
                if (e.target === courseModal) {
                    hideCourseModal();
                }
            });

            courseLinkForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(courseLinkForm);

                fetch(`/admin/courses/${currentCourseId}/update-link`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            hideCourseModal();
                            location.reload();
                        } else {
                            alert('Failed to save link. Please try again.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !courseModal.classList.contains('hidden')) {
                    hideCourseModal();
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('linkModal');
            const closeModal = document.getElementById('closeModal');
            const cancelBtn = document.getElementById('cancelBtn');
            const linkForm = document.getElementById('linkForm');
            const modalSessionTitle = document.getElementById('modalSessionTitle');
            const meetingLinkInput = document.getElementById('meetingLink');
            let currentSessionId = null;
            document.querySelectorAll('.link-modal-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    currentSessionId = this.dataset.modalSessionId;
                    const sessionTitle = this.dataset.modalSessionTitle;

                    modalSessionTitle.textContent = sessionTitle;
                    meetingLinkInput.value = '';

                    modal.classList.remove('hidden');
                });
            });

            function hideModal() {
                modal.classList.add('hidden');
            }

            closeModal.addEventListener('click', hideModal);
            cancelBtn.addEventListener('click', hideModal);

            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal();
                }
            });

            linkForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(linkForm);

                fetch(`/admin/course-sessions/${currentSessionId}/update-link`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            hideModal();
                            location.reload();
                        } else {
                            alert('Failed to save link. Please try again.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.qr-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const sessionId = this.getAttribute('data-session-id');
                    const sessionTitle = this.getAttribute('data-session-title');
                    const courseId = this.getAttribute('data-course-id');
                    const courseTitle = this.getAttribute('data-course-title');

                    if (sessionId) {
                        showQRCode(sessionId, sessionTitle, courseId);
                    } else {
                        showCourseQRCode(courseId, courseTitle);
                    }
                });
            });
        });

        function showQRCode(sessionId, sessionTitle, courseId) {
            document.getElementById('qrModal').classList.remove('hidden');
            document.getElementById('sessionTitle').textContent = sessionTitle;

            const qrUrl = `/admin/courses/${courseId}/sessions/${sessionId}/qr`;
            const qrImage = document.getElementById('qrImage');
            qrImage.src = qrUrl;

            document.getElementById('downloadQRBtn').onclick = function() {
                downloadQR(sessionTitle, qrUrl);
            };
        }

        function showCourseQRCode(courseId, courseTitle) {
            document.getElementById('qrModal').classList.remove('hidden');
            document.getElementById('sessionTitle').textContent = courseTitle;

            const qrUrl = `/admin/courses/${courseId}/qr`;
            const qrImage = document.getElementById('qrImage');
            qrImage.src = qrUrl;

            document.getElementById('downloadQRBtn').onclick = function() {
                downloadQR(courseTitle, qrUrl);
            };
        }

        function closeQRModal() {
            document.getElementById('qrModal').classList.add('hidden');
        }

        function downloadQR(title, qrUrl) {
            const img = new Image();
            img.crossOrigin = "anonymous";
            img.src = qrUrl;

            img.onload = function() {
                const canvas = document.createElement('canvas');
                canvas.width = img.width;
                canvas.height = img.height;

                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);

                const link = document.createElement('a');
                link.download = `QR_Absensi_${title.replace(/\s+/g, '_')}.png`;
                link.href = canvas.toDataURL("image/png");
                link.click();
            };
        }

        window.onclick = function(event) {
            const modal = document.getElementById('qrModal');
            if (event.target === modal) {
                closeQRModal();
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeQRModal();
            }
        });
    </script>
@endpush
