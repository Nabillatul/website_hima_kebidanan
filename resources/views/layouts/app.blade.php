<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Beranda') | HIMA Kebidanan UPTT</title>
    <meta name="description" content="@yield('meta-description', 'Sistem Informasi resmi Himpunan Mahasiswa Kebidanan Universitas Pahlawan Tuanku Tambusai - Kabinet Vibidan')">
    <meta name="theme-color" content="#1e2266">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', 'HIMA Kebidanan UPTT')">
    <meta property="og:description" content="@yield('meta-description', 'Sistem Informasi Resmi HIMA Kebidanan UPTT')">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hima.png') }}">

    <!-- Google Fonts Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Tailwind CSS & CDN Assets (Fallback saat Vite belum di-build) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            navy: {
                                50: '#f0f4ff', 100: '#e0eaff', 200: '#c7d7fe', 300: '#a4baf9',
                                400: '#7b93f4', 500: '#5569ec', 600: '#3d4ae0', 700: '#2f38cc',
                                800: '#2b31a7', 900: '#1e2266', 950: '#0f1240', DEFAULT: '#1e2266',
                            },
                            pink: {
                                DEFAULT: '#e91e8c', light: '#ff6bb5', dark: '#c01475',
                                50: '#fff0f8', 100: '#ffe3f3', 200: '#ffc6e7', 300: '#ff95d1',
                                400: '#ff53b3', 500: '#e91e8c', 600: '#d01078', 700: '#ac0a63',
                            },
                            cream: {
                                DEFAULT: '#FFF8F0', dark: '#F5EDE0', 50: '#fffcf9',
                                100: '#FFF8F0', 200: '#F5EDE0', 300: '#EDD9C3',
                            },
                        },
                        fontFamily: {
                            sans: ['Poppins', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
        <!-- AOS Animation -->
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
        <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
        <!-- Swiper.js -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>
    @endif

    <style>
        /* Base styles & utility classes */
        .btn-navy {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.5rem; background-color: #1e2266; color: white;
            font-weight: 600; border-radius: 0.75rem; transition: all 0.3s;
        }
        .btn-navy:hover { background-color: #2b31a7; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(30, 34, 102, 0.3); }
        .btn-pink {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.5rem; background-color: #e91e8c; color: white;
            font-weight: 600; border-radius: 0.75rem; transition: all 0.3s;
        }
        .btn-pink:hover { background-color: #c01475; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(233, 30, 140, 0.3); }
        .btn-outline-navy {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.5rem; border: 2px solid #1e2266; color: #1e2266;
            font-weight: 600; border-radius: 0.75rem; transition: all 0.3s;
        }
        .btn-outline-navy:hover { background-color: #1e2266; color: white; }
        .card {
            background-color: white; border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(30, 34, 102, 0.08); }
        .card-cream { background-color: #FFF8F0; border-radius: 1rem; overflow: hidden; }
        .badge-navy { display: inline-block; padding: 0.25rem 0.75rem; background-color: #1e2266; color: white; font-size: 0.75rem; font-weight: 600; border-radius: 9999px; }
        .badge-pink { display: inline-block; padding: 0.25rem 0.75rem; background-color: #e91e8c; color: white; font-size: 0.75rem; font-weight: 600; border-radius: 9999px; }
        .badge-cream { display: inline-block; padding: 0.25rem 0.75rem; background-color: #F5EDE0; color: #1e2266; font-size: 0.75rem; font-weight: 600; border-radius: 9999px; }
        .form-input {
            width: 100%; border-radius: 0.75rem; border: 1px solid #e2e8f0;
            padding: 0.625rem 0.875rem; font-size: 0.875rem; outline: none; transition: border-color 0.2s;
        }
        .form-input:focus { border-color: #1e2266; box-shadow: 0 0 0 2px rgba(30, 34, 102, 0.15); }
        .form-label { display: block; font-size: 0.875rem; font-weight: 500; color: #334155; margin-bottom: 0.375rem; }
        .img-zoom-container { overflow: hidden; }
        .img-zoom { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .card:hover .img-zoom { transform: scale(1.08); }
        .status-publish { display: inline-flex; align-items: center; padding: 0.125rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background-color: #dcfce7; color: #166534; }
        .status-draft { display: inline-flex; align-items: center; padding: 0.125rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background-color: #fef9c3; color: #854d0e; }
        .status-akan-datang { display: inline-flex; align-items: center; padding: 0.125rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background-color: #dbeafe; color: #1e40af; }
        .status-selesai { display: inline-flex; align-items: center; padding: 0.125rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background-color: #f1f5f9; color: #475569; }

        /* Hero Animation */
        .hero-word { display: inline-block; opacity: 0; transform: translateY(25px); animation: heroWordUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes heroWordUp { to { opacity: 1; transform: translateY(0); } }

        /* Lightbox Overlay */
        .lightbox-overlay { position: fixed; inset: 0; background-color: rgba(15, 18, 64, 0.95); z-index: 9999; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(8px); }
    </style>

    @stack('styles')
</head>
<body class="bg-white text-gray-800 font-sans antialiased flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false }">

    @include('components.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('components.footer')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Lucide Icons
            if (window.lucide) { lucide.createIcons(); }

            // AOS init
            if (window.AOS) {
                AOS.init({ duration: 600, easing: 'ease-out-cubic', once: true, offset: 60 });
            }

            // Navbar scroll effect
            const navbar = document.getElementById('navbar');
            if (navbar) {
                const onScroll = () => {
                    if (window.scrollY > 40) { navbar.classList.add('scrolled'); }
                    else { navbar.classList.remove('scrolled'); }
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }

            // Counting up animation
            const counters = document.querySelectorAll('[data-counter]');
            if (counters.length) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && !entry.target.dataset.counted) {
                            entry.target.dataset.counted = 'true';
                            const target = parseInt(entry.target.dataset.counter);
                            let count = 0;
                            const step = Math.ceil(target / 40);
                            const timer = setInterval(() => {
                                count += step;
                                if (count >= target) {
                                    entry.target.textContent = target;
                                    clearInterval(timer);
                                } else {
                                    entry.target.textContent = count;
                                }
                            }, 30);
                        }
                    });
                }, { threshold: 0.5 });
                counters.forEach(c => observer.observe(c));
            }

            // Swipers
            if (window.Swiper) {
                new Swiper('.swiper-berita', {
                    slidesPerView: 1, spaceBetween: 24, loop: true,
                    autoplay: { delay: 4500, disableOnInteraction: false },
                    pagination: { el: '.swiper-pagination', clickable: true },
                    breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
                });
                new Swiper('.swiper-galeri', {
                    slidesPerView: 2, spaceBetween: 16, loop: true,
                    autoplay: { delay: 3500, disableOnInteraction: false },
                    pagination: { el: '.swiper-pagination-galeri', clickable: true },
                    breakpoints: { 640: { slidesPerView: 3 }, 1024: { slidesPerView: 4 } }
                });
            }

            // Lightbox
            const lightboxTriggers = document.querySelectorAll('[data-lightbox]');
            if (lightboxTriggers.length) {
                lightboxTriggers.forEach(el => {
                    el.addEventListener('click', (e) => {
                        e.preventDefault();
                        const src = el.dataset.lightbox;
                        const cap = el.dataset.caption || '';
                        const modal = document.createElement('div');
                        modal.className = 'lightbox-overlay';
                        modal.innerHTML = `
                            <div class="relative max-w-4xl p-4 text-center">
                                <button class="absolute -top-10 right-0 text-white text-3xl font-bold hover:text-pink transition-colors">&times;</button>
                                <img src="${src}" class="max-h-[80vh] max-w-full rounded-2xl shadow-2xl mx-auto" />
                                <p class="text-white/90 text-sm mt-3 font-medium">${cap}</p>
                            </div>
                        `;
                        modal.addEventListener('click', () => modal.remove());
                        document.body.appendChild(modal);
                    });
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
