<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta-description', 'ITERA Career Development Center - Platform pembelajaran online terdepan untuk meningkatkan skill profesional Anda.')">
    <meta name="keywords" content="@yield('meta-keywords', 'kursus online, pelatihan, sertifikat, ITERA, career development, skill development, pembelajaran digital')">
    <meta name="author" content="ITERA Career Development Center">
    <meta property="og:title" content="@yield('og-title', 'ITERA Career Development Center')">
    <meta property="og:description" content="@yield('og-description', 'Platform pembelajaran online terdepan untuk meningkatkan skill profesional Anda.')">
    <meta property="og:image" content="@yield('og-image', asset('images/og-image.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ITERA CDC">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter-title', 'ITERA Career Development Center')">
    <meta name="twitter:description" content="@yield('twitter-description', 'Platform pembelajaran online terdepan untuk meningkatkan skill profesional Anda.')">
    <meta name="twitter:image" content="@yield('twitter-image', asset('images/og-image.jpg'))">
    <meta name="theme-color" content="#31326F">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ITERA CDC">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icons/favicon-16x16.png') }}">

    <title>@yield('title', 'ITERA Career Development Center - Tingkatkan Skill Profesional Anda')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        primary: '#5AC9E4',
                        secondary: '#4263EB',
                        accent: '#0096C7',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.5s ease-out',
                        'scale-in': 'scaleIn 0.3s ease-out',
                        'bounce-in': 'bounceIn 0.6s ease-out',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            },
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(20px)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: '1'
                            },
                        },
                        slideDown: {
                            '0%': {
                                transform: 'translateY(-20px)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: '1'
                            },
                        },
                        scaleIn: {
                            '0%': {
                                transform: 'scale(0.9)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'scale(1)',
                                opacity: '1'
                            },
                        },
                        bounceIn: {
                            '0%': {
                                transform: 'scale(0.3)',
                                opacity: '0'
                            },
                            '50%': {
                                transform: 'scale(1.05)'
                            },
                            '70%': {
                                transform: 'scale(0.9)'
                            },
                            '100%': {
                                transform: 'scale(1)',
                                opacity: '1'
                            },
                        },
                    },
                    backdropBlur: {
                        xs: '2px',
                    },
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --primary: #5AC9E4;
            --primary-dark: #3FB3CE;
            --primary-light: #8ADDF0;

            --secondary: #7BD3EA;
            --secondary-dark: #55BDD2;
            --secondary-light: #A6E4F5;

            --accent: #D4F2F9;
            --accent-dark: #B6E7F3;
            --accent-light: #ECFAFD;

            --gradient-start: #5AC9E4;
            --gradient-end: #7BD3EA;
            --gradient-accent: linear-gradient(135deg, var(--accent-light), rgba(122, 211, 234, 0.25));

            --shadow-primary: rgba(90, 201, 228, 0.18);
            --shadow-secondary: rgba(123, 211, 234, 0.18);
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .bg-primary-dark {
            background-color: var(--primary-dark);
        }

        .bg-primary-light {
            background-color: var(--primary-light);
        }

        .bg-secondary {
            background-color: var(--secondary);
        }

        .bg-secondary-dark {
            background-color: var(--secondary-dark);
        }

        .bg-secondary-light {
            background-color: var(--secondary-light);
        }

        .bg-accent {
            background-color: var(--accent);
        }

        .bg-accent-dark {
            background-color: var(--accent-dark);
        }

        .bg-accent-light {
            background-color: var(--accent-light);
        }

        .text-primary {
            color: var(--primary);
        }

        .text-primary-dark {
            color: var(--primary-dark);
        }

        .text-primary-light {
            color: var(--primary-light);
        }

        .text-secondary {
            color: var(--secondary);
        }

        .text-secondary-dark {
            color: var(--secondary-dark);
        }

        .text-secondary-light {
            color: var(--secondary-light);
        }

        .text-accent {
            color: var(--accent);
        }

        .text-accent-dark {
            color: var(--accent-dark);
        }

        .text-accent-light {
            color: var(--accent-light);
        }

        .border-primary {
            border-color: var(--primary);
        }

        .border-secondary {
            border-color: var(--secondary);
        }

        .border-accent {
            border-color: var(--accent);
        }

        /* Gradient backgrounds */
        .gradient-bg {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
        }

        .gradient-bg-reverse {
            background: linear-gradient(135deg, var(--gradient-end), var(--gradient-start));
        }

        .gradient-accent {
            background: var(--gradient-accent);
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Glass morphism effects */
        .glass {
            backdrop-filter: blur(16px) saturate(180%);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-dark {
            backdrop-filter: blur(16px) saturate(180%);
            background: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-primary {
            backdrop-filter: blur(16px) saturate(180%);
            background: rgba(49, 50, 111, 0.1);
            border: 1px solid rgba(49, 50, 111, 0.2);
        }

        /* Interactive effects */
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px var(--shadow-primary);
        }

        .hover-scale {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }

        .hover-glow:hover {
            box-shadow: 0 0 30px rgba(109, 148, 197, 0.3);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .text-responsive-sm {
            font-size: clamp(0.875rem, 2vw, 1rem);
        }

        .text-responsive-base {
            font-size: clamp(1rem, 2.5vw, 1.125rem);
        }

        .text-responsive-lg {
            font-size: clamp(1.125rem, 3vw, 1.25rem);
        }

        .text-responsive-xl {
            font-size: clamp(1.25rem, 4vw, 1.5rem);
        }

        .text-responsive-2xl {
            font-size: clamp(1.5rem, 5vw, 2rem);
        }

        .text-responsive-3xl {
            font-size: clamp(1.875rem, 6vw, 2.5rem);
        }

        .text-responsive-4xl {
            font-size: clamp(2.25rem, 7vw, 3rem);
        }

        /* Animation utilities */
        .animate-in {
            animation: slideUp 0.5s ease-out forwards;
        }

        .animate-delay-100 {
            animation-delay: 100ms;
        }

        .animate-delay-200 {
            animation-delay: 200ms;
        }

        .animate-delay-300 {
            animation-delay: 300ms;
        }

        .animate-delay-500 {
            animation-delay: 500ms;
        }

        .focus-ring {
            @apply focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 focus:ring-offset-2;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .print-break {
                page-break-before: always;
            }
        }

        @media (prefers-color-scheme: dark) {
            .auto-dark {
                --tw-bg-opacity: 1;
                background-color: rgb(17 24 39 / var(--tw-bg-opacity));
                --tw-text-opacity: 1;
                color: rgb(243 244 246 / var(--tw-text-opacity));
            }
        }

        @media (prefers-contrast: high) {
            .high-contrast {
                filter: contrast(1.2);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hover-lift:hover {
                transform: none;
            }

            .animate-in,
            .hover-scale:hover,
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    @stack('styles')
    @yield('page-styles')
</head>

<body class="bg-gray-50 font-sans antialiased selection:bg-primary/20 selection:text-primary">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-primary text-white px-4 py-2 rounded-lg focus-ring z-50">
        Skip to main content
    </a>
    <div id="loading-screen" class="fixed inset-0 bg-white z-50 flex items-center justify-center"
        x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="text-center">
            <div class="w-16 h-16 bg-primary rounded-full mx-auto mb-4 flex items-center justify-center animate-bounce">
                <i class="fas fa-graduation-cap text-white text-2xl"></i>
            </div>
            <p class="text-primary font-semibold">Loading...</p>
        </div>
    </div>

    <main id="main-content" class="min-h-screen">

        @yield('content')
        <div x-data="{ open: false }">
            <nav class="gradient-bg shadow-2xl fixed w-full top-0 z-50 border-b border-white/20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 flex items-center justify-center">
                                <img src="{{ asset('img/logo.png') }}">
                            </div>
                            <div class="text-white">
                                <h3 class="font-bold text-lg">ITERA CDC</h3>
                            </div>
                        </div>

                        <div class="hidden md:flex items-center space-x-8">
                            <a href="{{ route('beranda') }}#beranda"
                                class="text-white hover:text-accent transition duration-300 font-medium">Beranda</a>
                            <a href="{{ route('beranda') }}#kursus"
                                class="text-white hover:text-accent transition duration-300 font-medium">Kursus</a>
                            <a href="{{ route('beranda') }}#tentang"
                                class="text-white hover:text-accent transition duration-300 font-medium">Tentang
                                Kami</a>
                            <a href="{{ route('beranda') }}#kontak"
                                class="text-white hover:text-accent transition duration-300 font-medium">Kontak</a>
                            @guest
                                <a href="{{ route('login') }}">
                                    <button
                                        class="bg-white text-primary px-6 py-2 rounded-full font-semibold hover:bg-accent hover:text-primary transition duration-300 shadow-lg">
                                        Login
                                    </button>
                                </a>
                            @endguest

                            @auth
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open"
                                        class="flex items-center space-x-2 bg-white text-primary px-4 py-2 rounded-full font-semibold hover:bg-accent hover:text-primary transition duration-300 shadow-lg">
                                        <i class="fas fa-user text-sm"></i>
                                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </button>

                                    <div x-show="open" @click.away="open = false"
                                        class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg overflow-hidden z-50">
                                        @if (auth()->user()->role === 'admin')
                                            <a href="{{ route('admin.dashboard') }}"
                                                class="block px-4 py-2 text-primary text-gray-700 hover:bg-gray-100">Dashboard</a>
                                        @else
                                            <a href="{{ route('user.dashboard') }}"
                                                class="block px-4 py-2 text-primary text-gray-700 hover:bg-gray-100">Kursus
                                                Anda</a>
                                        @endif

                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">Logout</button>
                                        </form>
                                    </div>
                                </div>
                            @endauth

                        </div>

                        @auth
                            <div class="flex items-center gap-3 md:hidden mr-3">
                                <div class="w-9 h-9 flex items-center justify-center rounded-full bg-white/20 text-white">
                                    <i class="fas fa-user text-base"></i>
                                </div>
                                <div class="flex flex-col leading-none">
                                    <span class="text-white font-semibold text-sm">{{ auth()->user()->name }}</span>
                                    <span class="text-white text-xs capitalize">{{ auth()->user()->role }}</span>
                                </div>
                            </div>
                        @endauth

                        <button @click="open = !open" class="md:hidden text-white">
                            <i :class="open ? 'fas fa-times' : 'fas fa-bars'" class="text-xl"></i>
                        </button>

                    </div>
                </div>

                <div x-show="open" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    class="md:hidden bg-white/10 backdrop-blur-lg border-t border-white/20">
                    <div class="px-4 py-6 space-y-4">
                        <a href="{{ route('beranda') }}#beranda"
                            class="block text-white hover:text-accent transition duration-300 font-medium py-2">
                            Beranda
                        </a>
                        <a href="{{ route('beranda') }}#kursus"
                            class="block text-white hover:text-accent transition duration-300 font-medium py-2">
                            Kursus
                        </a>
                        <a href="{{ route('beranda') }}#tentang"
                            class="block text-white hover:text-accent transition duration-300 font-medium py-2">
                            Tentang Kami
                        </a>
                        <a href="{{ route('beranda') }}#kontak"
                            class="block text-white hover:text-accent transition duration-300 font-medium py-2">
                            Kontak
                        </a>
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                    class="block text-white hover:text-accent transition duration-300 font-medium py-2">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('user.dashboard') }}"
                                    class="block text-white hover:text-accent transition duration-300 font-medium py-2">
                                    Kursus Anda
                                </a>
                            @endif

                            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-white text-primary px-6 py-2 rounded-full font-semibold hover:bg-accent hover:text-primary transition duration-300 shadow-lg">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}">
                                <button
                                    class="w-full bg-white text-primary px-6 py-3 rounded-full font-semibold hover:bg-accent transition duration-300 shadow-lg mt-4">
                                    Login
                                </button>
                            </a>
                        @endauth
                    </div>

                </div>
            </nav>
        </div>
    </main>
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
    <div id="cookie-banner"
        class="fixed bottom-4 left-4 right-4 md:left-auto md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 p-6 z-40"
        x-data="{ show: false }" x-show="show" x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="mb-4">
            <h3 class="font-semibold text-primary mb-2">🍪 Cookie Notice</h3>
            <p class="text-sm text-gray-600">Kami menggunakan cookie untuk meningkatkan pengalaman Anda di website ini.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <button @click="show = false"
                class="flex-1 bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-dark transition duration-300 text-sm">
                Terima
            </button>
            <button @click="show = false"
                class="border border-gray-300 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition duration-300 text-sm">
                Tolak
            </button>
        </div>
    </div>
    <button id="back-to-top"
        class="fixed bottom-20 md:bottom-6 right-6 w-12 h-12 bg-primary text-white rounded-full shadow-2xl opacity-100 visible hover:bg-primary-dark hover:scale-110 z-30"
        onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="fas fa-chevron-up"></i>
    </button>
    <div id="offline-indicator"
        class="fixed top-0 left-0 right-0 bg-red-500 text-white text-center py-2 text-sm transform -translate-y-full transition-transform duration-300 z-50">
        <i class="fas fa-wifi mr-2"></i>Tidak ada koneksi internet
    </div>

    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };
        if (window.jQuery) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }

        window.AppConfig = {
            baseUrl: '{{ url('/') }}',
            apiUrl: '{{ url('/api') }}',
            locale: '{{ app()->getLocale() }}',
            timezone: '{{ config('app.timezone') }}',
            version: '{{ config('app.version', '1.0.0') }}'
        };

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const loadingScreen = document.getElementById('loading-screen');
                if (loadingScreen) {
                    loadingScreen.style.opacity = '0';
                    setTimeout(() => {
                        loadingScreen.style.display = 'none';
                    }, 300);
                }
            }, 1000);
        });

        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('back-to-top');
            if (window.scrollY > 300) {
                backToTop.classList.remove('opacity-0', 'invisible');
                backToTop.classList.add('opacity-100', 'visible');
            } else {
                backToTop.classList.add('opacity-0', 'invisible');
                backToTop.classList.remove('opacity-100', 'visible');
            }
        });

        function updateOnlineStatus() {
            const indicator = document.getElementById('offline-indicator');
            if (!navigator.onLine) {
                indicator.classList.remove('-translate-y-full');
            } else {
                indicator.classList.add('-translate-y-full');
            }
        }

        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        window.showToast = function(message, type = 'info', duration = 5000) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };

            toast.className =
                `${colors[type]} text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 transform translate-x-full transition-transform duration-300`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white/80 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            `;

            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);

            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        };
        document.addEventListener('alpine:init', () => {
            if (!localStorage.getItem('cookie-consent')) {
                setTimeout(() => {
                    const banner = document.querySelector('#cookie-banner [x-data]').__x.$data;
                    banner.show = true;
                }, 2000);
            }
        });
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js')
                    .then(function(registration) {
                        console.log('SW registered: ', registration);
                    })
                    .catch(function(registrationError) {
                        console.log('SW registration failed: ', registrationError);
                    });
            });
        }
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    </script>

    @stack('scripts')

    @yield('page-scripts')

    @if (config('app.env') === 'production')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google.analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ config('services.google.analytics_id') }}');
        </script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session('error') }}',
                timer: 5000,
                showConfirmButton: true
            });
        </script>
    @endif

    <script>
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Error!',
                html: `
            <div class="text-start">
                <ul style="list-style-position: inside; padding-left: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        `,
                showConfirmButton: true,
            });
        @endif
    </script>
    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: '{{ session('warning') }}',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    <footer class="bg-white border-t-2 border-[var(--accent)] py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 mb-8 sm:mb-12">
                <div class="sm:col-span-2">
                    <div class="flex items-center space-x-3 sm:space-x-4 mb-4 sm:mb-6">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center">
                            <img src="{{ asset('img/logo.png') }}">
                        </div>
                        <div>
                            <h3 class="font-bold text-lg sm:text-xl text-[var(--text-dark)]">ITERA CDC</h3>
                            <p class="text-xs sm:text-sm text-[var(--text-muted)]">Career Development Center</p>
                        </div>
                    </div>
                    <p class="text-sm sm:text-base text-[var(--text-muted)] mb-4 sm:mb-6 leading-relaxed max-w-md">
                        Institut Teknologi Sumatera Career Development Center berkomitmen mengembangkan talenta digital
                        Indonesia melalui program pelatihan berkualitas tinggi.
                    </p>
                    <div class="flex space-x-3 sm:space-x-4">
                        <a href="https://www.instagram.com/karier.itera/" target="_blank"
                            class="w-9 h-9 sm:w-10 sm:h-10 bg-[var(--accent-light)] rounded-full flex items-center justify-center text-[var(--primary)] hover:bg-[var(--primary)] hover:text-white transition-all duration-300 border border-[var(--accent-dark)]">
                            <i class="fab fa-instagram text-sm sm:text-base"></i>
                        </a>
                        <a href="https://tracerstudy.itera.ac.id/" target="_blank"
                            class="w-9 h-9 sm:w-10 sm:h-10 bg-[var(--accent-light)] rounded-full flex items-center justify-center text-[var(--primary)] hover:bg-[var(--primary)] hover:text-white transition-all duration-300 border border-[var(--accent-dark)]">
                            <i class="fas fa-globe text-sm sm:text-base"></i>
                        </a>
                        <a href="#"
                            class="w-9 h-9 sm:w-10 sm:h-10 bg-[var(--accent-light)] rounded-full flex items-center justify-center text-[var(--primary)] hover:bg-[var(--primary)] hover:text-white transition-all duration-300 border border-[var(--accent-dark)]">
                            <i class="fab fa-linkedin text-sm sm:text-base"></i>
                        </a>
                        <a href="#"
                            class="w-9 h-9 sm:w-10 sm:h-10 bg-[var(--accent-light)] rounded-full flex items-center justify-center text-[var(--primary)] hover:bg-[var(--primary)] hover:text-white transition-all duration-300 border border-[var(--accent-dark)]">
                            <i class="fab fa-youtube text-sm sm:text-base"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-base sm:text-lg text-[var(--text-dark)] mb-4 sm:mb-6">Program</h3>
                    <ul class="space-y-2 sm:space-y-3">
                        <li><a href="#"
                                class="text-xs sm:text-sm text-[var(--text-muted)] hover:text-[var(--primary)] transition-colors duration-300 flex items-center group">
                                <i
                                    class="fas fa-chevron-right text-[var(--primary)] text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Web Development
                            </a></li>
                        <li><a href="#"
                                class="text-xs sm:text-sm text-[var(--text-muted)] hover:text-[var(--primary)] transition-colors duration-300 flex items-center group">
                                <i
                                    class="fas fa-chevron-right text-[var(--primary)] text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Data Science
                            </a></li>
                        <li><a href="#"
                                class="text-xs sm:text-sm text-[var(--text-muted)] hover:text-[var(--primary)] transition-colors duration-300 flex items-center group">
                                <i
                                    class="fas fa-chevron-right text-[var(--primary)] text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                Digital Marketing
                            </a></li>
                        <li><a href="#"
                                class="text-xs sm:text-sm text-[var(--text-muted)] hover:text-[var(--primary)] transition-colors duration-300 flex items-center group">
                                <i
                                    class="fas fa-chevron-right text-[var(--primary)] text-xs mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                UI/UX Design
                            </a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-base sm:text-lg text-[var(--text-dark)] mb-4 sm:mb-6">Kontak</h3>
                    <ul class="space-y-2 sm:space-y-3">
                        <li class="flex items-start text-xs sm:text-sm text-[var(--text-muted)]">
                            <i class="fas fa-map-marker-alt w-4 sm:w-5 mr-2 sm:mr-3 text-[var(--primary)] mt-0.5"></i>
                            <span>Jalan Terusan Ryacudu, Way Huwi, Lampung Selatan</span>
                        </li>
                        <li class="flex items-center text-xs sm:text-sm text-[var(--text-muted)]">
                            <i class="fas fa-phone w-4 sm:w-5 mr-2 sm:mr-3 text-[var(--primary)]"></i>
                            <a href="tel:07218030188" class="hover:text-[var(--primary)] transition-colors">(0721)
                                8030188</a>
                        </li>
                        <li class="flex items-center text-xs sm:text-sm text-[var(--text-muted)]">
                            <i class="fas fa-envelope w-4 sm:w-5 mr-2 sm:mr-3 text-[var(--primary)]"></i>
                            <a href="mailto:cdc@itera.ac.id"
                                class="hover:text-[var(--primary)] transition-colors">cdc@itera.ac.id</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t-2 border-[var(--accent)] pt-6 sm:pt-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <p class="text-xs sm:text-sm text-[var(--text-muted)] text-center sm:text-left">
                        © 2025 ITERA Career Development Center. All rights reserved.
                    </p>
                    <div class="flex items-center gap-4 sm:gap-6 text-xs sm:text-sm">
                        <a href="#"
                            class="text-[var(--text-muted)] hover:text-[var(--primary)] transition-colors">Privacy
                            Policy</a>
                        <a href="#"
                            class="text-[var(--text-muted)] hover:text-[var(--primary)] transition-colors">Terms of
                            Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
