@php
    $profilNavbar = \App\Models\ProfilHima::getInstance();
@endphp

<nav id="navbar" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
                @if($profilNavbar->logo_url)
                    <img src="{{ $profilNavbar->logo_url }}"
                         alt="Logo {{ $profilNavbar->nama_organisasi }}"
                         class="h-11 w-11 object-contain transition-transform group-hover:scale-105 drop-shadow-sm">
                @else
                    <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-pink to-pink-dark text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        {{ substr($profilNavbar->nama_organisasi ?? 'HIMA', 0, 1) }}
                    </div>
                @endif
                <div>
                    <span class="block font-bold text-base tracking-tight nav-text leading-tight">{{ $profilNavbar->nama_organisasi ?? 'HIMA Kebidanan' }}</span>
                    <span class="block text-xs font-medium nav-text-muted">{{ $profilNavbar->nama_kabinet ?? 'Universitas Pahlawan' }}</span>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-1.5 lg:gap-2">
                @php
                    $links = [
                        ['Beranda', 'beranda'],
                        ['Tentang', 'tentang'],
                        ['Program Kerja', 'program-kerja.index'],
                        ['Berita', 'berita.index'],
                        ['Agenda', 'agenda.index'],
                        ['Galeri', 'galeri.index'],
                        ['Edukasi', 'edukasi.index'],
                        ['Kontak', 'kontak.index'],
                    ];
                @endphp

                @foreach($links as [$title, $routeName])
                    <a href="{{ route($routeName) }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all duration-200 nav-link
                              {{ request()->routeIs($routeName) || request()->routeIs(explode('.', $routeName)[0].'.*') ? 'nav-link-active font-semibold' : '' }}">
                        {{ $title }}
                    </a>
                @endforeach
            </div>

            <!-- Login / Panel Admin Button -->
            <div class="hidden md:flex items-center gap-2">
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="btn-pink text-xs px-4 py-2.5 rounded-xl shadow-sm inline-flex items-center gap-1.5 font-semibold">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        <span>Panel Admin</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="btn-navy text-xs px-4 py-2.5 rounded-xl shadow-sm inline-flex items-center gap-1.5 font-semibold">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                        <span>Login Admin</span>
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen"
                    type="button"
                    class="md:hidden p-2 rounded-xl text-gray-700 hover:bg-gray-100/50 nav-text transition-colors">
                <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenuOpen"></i>
                <i data-lucide="x" class="w-6 h-6" x-show="mobileMenuOpen" style="display: none;"></i>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2 scale-98"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
             class="md:hidden bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-gray-100 p-4 mb-4"
             style="display: none;">
            <div class="space-y-1">
                @foreach($links as [$title, $routeName])
                    <a href="{{ route($routeName) }}"
                       @click="mobileMenuOpen = false"
                       class="block px-4 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-cream hover:text-navy transition-colors
                              {{ request()->routeIs($routeName) ? 'bg-cream text-navy font-bold' : '' }}">
                        {{ $title }}
                    </a>
                @endforeach
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100">
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="btn-pink w-full justify-center text-center text-xs py-2.5">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 mr-1"></i>
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="btn-navy w-full justify-center text-center text-xs py-2.5">
                        <i data-lucide="lock" class="w-4 h-4 mr-1"></i>
                        Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    #navbar {
        background: transparent;
    }
    #navbar.scrolled {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        box-shadow: 0 4px 20px -2px rgba(30, 34, 102, 0.08);
    }
    /* Default hero state */
    #navbar:not(.scrolled) .nav-text { color: #ffffff; }
    #navbar:not(.scrolled) .nav-text-muted { color: rgba(255, 255, 255, 0.75); }
    #navbar:not(.scrolled) .nav-link { color: rgba(255, 255, 255, 0.85); }
    #navbar:not(.scrolled) .nav-link:hover { color: #ffffff; background: rgba(255, 255, 255, 0.15); }
    #navbar:not(.scrolled) .nav-link-active { color: #ffffff; background: rgba(255, 255, 255, 0.22); }

    /* Scrolled state */
    #navbar.scrolled .nav-text { color: #1e2266; }
    #navbar.scrolled .nav-text-muted { color: #e91e8c; }
    #navbar.scrolled .nav-link { color: #334155; }
    #navbar.scrolled .nav-link:hover { color: #1e2266; background: #FFF8F0; }
    #navbar.scrolled .nav-link-active { color: #1e2266; background: #FFF8F0; font-weight: 600; }
</style>

