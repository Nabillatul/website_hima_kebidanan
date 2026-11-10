<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') | Admin HIMA Kebidanan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hima.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])
    @else
        <!-- Tailwind CSS & CDN Assets -->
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
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
        <script src="https://unpkg.com/lucide@latest"></script>
    @endif

    <style>
        .admin-card { background-color: white; border-radius: 1rem; border: 1px solid #f1f5f9; padding: 1.5rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); }
        .admin-nav-item {
            display: flex; items-center; gap: 0.75rem; padding: 0.625rem 0.875rem;
            border-radius: 0.75rem; color: rgba(255, 255, 255, 0.75); font-size: 0.875rem;
            font-weight: 500; transition: all 0.2s;
        }
        .admin-nav-item:hover { color: white; background-color: rgba(255, 255, 255, 0.12); }
        .admin-nav-item.active { background-color: rgba(255, 255, 255, 0.2); color: white; font-weight: 600; }
        .btn-navy { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background-color: #1e2266; color: white; font-weight: 600; border-radius: 0.75rem; transition: all 0.2s; }
        .btn-navy:hover { background-color: #2b31a7; }
        .btn-pink { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background-color: #e91e8c; color: white; font-weight: 600; border-radius: 0.75rem; transition: all 0.2s; }
        .btn-pink:hover { background-color: #c01475; }
        .form-input { width: 100%; border-radius: 0.75rem; border: 1px solid #cbd5e1; padding: 0.5rem 0.75rem; font-size: 0.75rem; outline: none; }
        .form-input:focus { border-color: #1e2266; box-shadow: 0 0 0 2px rgba(30, 34, 102, 0.15); }
        .form-label { display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.025em; }
        .badge-navy { display: inline-block; padding: 0.125rem 0.5rem; background-color: #1e2266; color: white; font-size: 0.65rem; font-weight: 700; border-radius: 9999px; }
        .badge-pink { display: inline-block; padding: 0.125rem 0.5rem; background-color: #e91e8c; color: white; font-size: 0.65rem; font-weight: 700; border-radius: 9999px; }
        .badge-cream { display: inline-block; padding: 0.125rem 0.5rem; background-color: #F5EDE0; color: #1e2266; font-size: 0.65rem; font-weight: 700; border-radius: 9999px; }
        .status-publish { display: inline-flex; align-items: center; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background-color: #dcfce7; color: #166534; }
        .status-draft { display: inline-flex; align-items: center; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background-color: #fef9c3; color: #854d0e; }
        .status-akan-datang { display: inline-flex; align-items: center; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background-color: #dbeafe; color: #1e40af; }
        .status-selesai { display: inline-flex; align-items: center; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; background-color: #f1f5f9; color: #475569; }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: window.innerWidth >= 1024 }">

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen && window.innerWidth < 1024"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-navy/60 backdrop-blur-sm z-30 lg:hidden"
         style="display: none;"></div>

    <!-- SIDEBAR -->
    <aside id="admin-sidebar"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-navy text-white flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 shadow-xl">

        <!-- Logo & Brand -->
        <div class="px-6 py-5 border-b border-white/10 flex items-center gap-3">
            <img src="{{ asset('images/logo-hima.png') }}" alt="Logo HIMA" class="h-10 w-10 object-contain rounded-full bg-white/10 p-1">
            <div class="overflow-hidden">
                <p class="font-bold text-sm text-white tracking-wide truncate">HIMA Kebidanan</p>
                <p class="text-xs text-pink font-medium truncate">Kabinet Vibidan</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Dashboard</span>
            </a>

            <div class="pt-3 pb-1 text-xs font-semibold text-white/40 uppercase tracking-wider px-3">Konten Profil</div>

            <a href="{{ route('admin.profil.edit') }}"
               class="admin-nav-item {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                <i data-lucide="building-2" class="w-4 h-4"></i>
                <span>Profil HIMA</span>
            </a>

            <a href="{{ route('admin.pengurus.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.pengurus.*') ? 'active' : '' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Kelola Pengurus</span>
            </a>

            <a href="{{ route('admin.program-kerja.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.program-kerja.*') ? 'active' : '' }}">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
                <span>Program Kerja</span>
            </a>

            <div class="pt-3 pb-1 text-xs font-semibold text-white/40 uppercase tracking-wider px-3">Publikasi & Agenda</div>

            <a href="{{ route('admin.berita.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <i data-lucide="newspaper" class="w-4 h-4"></i>
                <span>Berita & Info</span>
            </a>

            <a href="{{ route('admin.agenda.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                <span>Agenda Kegiatan</span>
            </a>

            <a href="{{ route('admin.album.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.album.*') ? 'active' : '' }}">
                <i data-lucide="image" class="w-4 h-4"></i>
                <span>Galeri Album</span>
            </a>

            <a href="{{ route('admin.edukasi.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.edukasi.*') ? 'active' : '' }}">
                <i data-lucide="book-heart" class="w-4 h-4"></i>
                <span>Edukasi Kesehatan</span>
            </a>

            <div class="pt-3 pb-1 text-xs font-semibold text-white/40 uppercase tracking-wider px-3">Interaksi & Sistem</div>

            @php $unreadCount = \App\Models\KritikSaran::belumDibaca()->count(); @endphp
            <a href="{{ route('admin.kritik-saran.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.kritik-saran.*') ? 'active' : '' }} flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                    <span>Kritik & Saran</span>
                </div>
                @if($unreadCount > 0)
                    <span class="bg-pink text-white text-xs font-bold rounded-full px-2 py-0.5">{{ $unreadCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.akun.index') }}"
               class="admin-nav-item {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
                <span>Pengaturan Akun</span>
            </a>
        </nav>

        <!-- Current User Card & Logout -->
        <div class="p-4 border-t border-white/10 bg-navy-950/40">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl bg-pink text-white font-bold flex items-center justify-center text-sm shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[11px] text-white/50 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-xs font-semibold flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-rose-500/20 text-white hover:text-rose-200 transition-colors">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    Keluar Sesi
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT WRAPPER -->
    <div class="lg:ml-64 flex flex-col min-h-screen">

        <!-- Topbar -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-20 shadow-xs">
            <div class="flex items-center justify-between px-4 sm:px-6 py-3">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 lg:hidden">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-navy">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('beranda') }}" target="_blank"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy bg-cream px-3 py-1.5 rounded-xl hover:bg-cream-200 transition-colors">
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Kunjungi Website</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="flash-message mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center gap-3 shadow-xs">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="flash-message mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center gap-3 shadow-xs">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 flex-shrink-0"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) { lucide.createIcons(); }
        });
    </script>
    @stack('scripts')
</body>
</html>
