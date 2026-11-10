@extends('layouts.app')

@section('title', 'Beranda')
@section('meta-description', 'Sistem Informasi resmi HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai - Kabinet Vibidan. Level Up, Show Up, Glow Up.')

@section('content')

<!-- HERO SECTION -->
<section class="relative min-h-[92vh] flex items-center bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white overflow-hidden pt-20 pb-16">
    <!-- Organic Ambient Lights -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-pink/20 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
    <div class="absolute top-1/2 -right-32 w-96 h-96 bg-navy-400/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="max-w-3xl">

            <!-- Pill Tag -->
            <div data-aos="fade-down" data-aos-duration="600"
                 class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-pink-light text-xs font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-pink animate-ping"></span>
                <span>{{ $profil->nama_kabinet }} &bull; Universitas Pahlawan</span>
            </div>

            <!-- Staggered Tagline Heading -->
            <h1 id="hero-tagline" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.15] mb-6">
                <span class="hero-word" style="animation-delay: 0.1s;">Level</span>
                <span class="hero-word" style="animation-delay: 0.25s;">Up,</span>
                <span class="hero-word" style="animation-delay: 0.4s;">Show</span>
                <span class="hero-word" style="animation-delay: 0.55s;">Up,</span>
                <span class="hero-word text-pink" style="animation-delay: 0.75s;">Glow Up.</span>
            </h1>

            <p data-aos="fade-up" data-aos-delay="400"
               class="text-base sm:text-lg text-white/80 leading-relaxed font-normal mb-8 max-w-2xl">
                Selamat datang di pusat informasi resmi Himpunan Mahasiswa Kebidanan Universitas Pahlawan Tuanku Tambusai. Wadah kolaborasi, prestasi, dan edukasi kesehatan ibu & anak.
            </p>

            <!-- CTA Buttons -->
            <div data-aos="fade-up" data-aos-delay="600" class="flex flex-wrap items-center gap-3 sm:gap-4">
                <a href="{{ route('tentang') }}"
                   class="btn-pink px-6 py-3 rounded-xl font-semibold shadow-lg shadow-pink/30 hover:shadow-pink/50 inline-flex items-center gap-2 text-sm transition-all">
                    <span>Profil & Pengurus</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('program-kerja.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-sm text-white bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-sm transition-all">
                    <i data-lucide="briefcase" class="w-4 h-4 text-pink"></i>
                    <span>Program Kerja</span>
                </a>
                <a href="{{ route('kontak.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-sm text-pink hover:text-white transition-all">
                    <i data-lucide="message-square" class="w-4 h-4"></i>
                    <span>Kritik & Saran</span>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Wave Separator to Cream Section -->
<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-10 md:h-14">
        <path d="M0,0 C480,60 960,60 1440,0 L1440,60 L0,60 Z" fill="#FFF8F0"/>
    </svg>
</div>

<!-- SECTION: PENGUMUMAN PENTING (JIKA ADA PINNED) -->
@if($pengumumanPenting->count() > 0)
<section class="bg-cream py-10 border-b border-cream-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-6" data-aos="fade-right">
            <span class="p-1.5 bg-pink text-white rounded-lg"><i data-lucide="pin" class="w-4 h-4"></i></span>
            <h2 class="text-xl font-bold text-navy">Pengumuman Penting</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($pengumumanPenting as $pengumuman)
                <div class="card bg-white p-5 border border-pink/20 relative" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <span class="badge-pink text-[11px] mb-2">{{ $pengumuman->kategori }}</span>
                    <h3 class="font-bold text-navy text-base mb-2 hover:text-pink transition-colors">
                        <a href="{{ route('berita.show', $pengumuman->slug) }}">{{ $pengumuman->judul }}</a>
                    </h3>
                    <p class="text-gray-600 text-xs line-clamp-2 mb-4 leading-relaxed">{{ $pengumuman->ringkasan }}</p>
                    <div class="flex items-center justify-between text-[11px] text-gray-400 pt-3 border-t border-gray-100">
                        <span class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            {{ $pengumuman->tanggal_terbit ? $pengumuman->tanggal_terbit->translatedFormat('d M Y') : '-' }}
                        </span>
                        <a href="{{ route('berita.show', $pengumuman->slug) }}" class="text-pink font-semibold hover:underline inline-flex items-center gap-0.5">
                            Detail <i data-lucide="chevron-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- SECTION: STATISTIK PENGHITUNG -->
<section class="bg-cream py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card p-6 text-center border-t-4 border-navy" data-aos="zoom-in" data-aos-delay="100">
                <div class="w-12 h-12 mx-auto mb-3 bg-navy/10 text-navy rounded-2xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-extrabold text-navy mb-1" data-counter="{{ $stats['pengurus'] }}">0</div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengurus Aktif</p>
            </div>

            <div class="card p-6 text-center border-t-4 border-pink" data-aos="zoom-in" data-aos-delay="200">
                <div class="w-12 h-12 mx-auto mb-3 bg-pink/10 text-pink rounded-2xl flex items-center justify-center">
                    <i data-lucide="briefcase" class="w-6 h-6"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-extrabold text-pink mb-1" data-counter="{{ $stats['proker'] }}">0</div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Program Kerja</p>
            </div>

            <div class="card p-6 text-center border-t-4 border-navy" data-aos="zoom-in" data-aos-delay="300">
                <div class="w-12 h-12 mx-auto mb-3 bg-navy/10 text-navy rounded-2xl flex items-center justify-center">
                    <i data-lucide="calendar" class="w-6 h-6"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-extrabold text-navy mb-1" data-counter="{{ $stats['agenda'] }}">0</div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Agenda Kegiatan</p>
            </div>

            <div class="card p-6 text-center border-t-4 border-pink" data-aos="zoom-in" data-aos-delay="400">
                <div class="w-12 h-12 mx-auto mb-3 bg-pink/10 text-pink rounded-2xl flex items-center justify-center">
                    <i data-lucide="book-heart" class="w-6 h-6"></i>
                </div>
                <div class="text-3xl sm:text-4xl font-extrabold text-pink mb-1" data-counter="{{ $stats['artikel'] }}">0</div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Artikel Edukasi</p>
            </div>
        </div>
    </div>
</section>

<!-- Wave Separator to White -->
<div class="wave-divider" style="background-color: #FFF8F0;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,50 C480,0 960,0 1440,50 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<!-- SECTION: BERITA TERBARU (SWIPER) -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10" data-aos="fade-up">
            <div>
                <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-2">Seputar HIMA</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Berita & Informasi Terbaru</h2>
            </div>
            <a href="{{ route('berita.index') }}" class="mt-4 md:mt-0 text-sm font-semibold text-pink hover:text-pink-dark inline-flex items-center gap-1">
                <span>Lihat Semua Berita</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <!-- Slider Swiper Berita -->
        @if($beritaTerbaru->count() > 0)
            <div class="swiper swiper-berita" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper pb-12">
                    @foreach($beritaTerbaru as $b)
                        <div class="swiper-slide h-auto">
                            <div class="card h-full flex flex-col group border border-gray-100">
                                <div class="img-zoom-container h-48 bg-gray-100 relative">
                                    @if($b->gambar)
                                        <img src="{{ $b->gambar_url }}" alt="{{ $b->judul }}" class="img-zoom">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-cream text-navy/30">
                                            <i data-lucide="newspaper" class="w-12 h-12"></i>
                                        </div>
                                    @endif
                                    <span class="absolute top-3 left-3 badge-navy shadow-sm">{{ $b->kategori }}</span>
                                </div>
                                <div class="p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-bold text-navy text-base group-hover:text-pink transition-colors line-clamp-2 mb-2">
                                            <a href="{{ route('berita.show', $b->slug) }}">{{ $b->judul }}</a>
                                        </h3>
                                        <p class="text-gray-600 text-xs line-clamp-3 leading-relaxed mb-4">
                                            {{ $b->ringkasan }}
                                        </p>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 border-t border-gray-100 text-xs text-gray-400">
                                        <span>{{ $b->tanggal_terbit ? $b->tanggal_terbit->translatedFormat('d M Y') : '-' }}</span>
                                        <a href="{{ route('berita.show', $b->slug) }}" class="text-navy font-semibold inline-flex items-center gap-1 group-hover:text-pink">
                                            <span>Baca</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        @else
            <div class="card p-10 bg-cream/30 border border-cream-200 text-center text-gray-400 max-w-md mx-auto" data-aos="fade-up">
                <div class="w-12 h-12 rounded-2xl bg-cream-200 text-navy mx-auto flex items-center justify-center mb-3">
                    <i data-lucide="newspaper" class="w-6 h-6 text-pink"></i>
                </div>
                <h4 class="font-bold text-navy text-sm mb-1">Belum Ada Berita Terbaru</h4>
                <p class="text-xs text-gray-500">Berita dan informasi resmi akan segera dipublikasikan di sini.</p>
            </div>
        @endif
    </div>
</section>

<!-- SECTION: AGENDA TERDEKAT & VISI RINGKAS (GRID) -->
<section class="py-16 bg-cream/60 border-y border-cream-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Agenda Terdekat (7 cols) -->
            <div class="lg:col-span-7" data-aos="fade-right">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-1">Jadwal Kami</span>
                        <h2 class="text-2xl font-extrabold text-navy">Agenda Kegiatan Terdekat</h2>
                    </div>
                    <a href="{{ route('agenda.index') }}" class="text-xs font-semibold text-navy hover:text-pink">Lihat Semua</a>
                </div>

                <div class="space-y-4">
                    @forelse($agendaTerdekat as $ag)
                        <div class="card p-5 bg-white flex items-start gap-4 hover:border-pink/30 border border-transparent transition-all">
                            <!-- Tanggal Box -->
                            <div class="flex-shrink-0 w-16 h-16 rounded-2xl bg-gradient-to-br from-navy to-navy-800 text-white flex flex-col items-center justify-center shadow-md">
                                <span class="text-lg font-extrabold leading-none">{{ $ag->tanggal->format('d') }}</span>
                                <span class="text-[10px] uppercase font-bold text-pink tracking-wider mt-1">{{ $ag->tanggal->translatedFormat('M') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="badge-cream text-[10px] font-bold">{{ $ag->status_label }}</span>
                                    @if($ag->waktu_mulai)
                                        <span class="text-xs text-gray-400 flex items-center gap-1">
                                            <i data-lucide="clock" class="w-3 h-3"></i> {{ $ag->waktu_mulai }} WIB
                                        </span>
                                    @endif
                                </div>
                                <h3 class="font-bold text-navy text-sm sm:text-base leading-snug mb-1 truncate">{{ $ag->nama_kegiatan }}</h3>
                                <p class="text-xs text-gray-500 flex items-center gap-1 truncate">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-pink flex-shrink-0"></i>
                                    <span>{{ $ag->lokasi ?? 'Diumumkan kemudian' }}</span>
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="card p-8 bg-white text-center text-gray-400 text-sm">
                            <i data-lucide="calendar-check" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                            <p>Tidak ada agenda mendatang dalam waktu dekat.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Ringkasan Visi HIMA (5 cols) -->
            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="card bg-navy text-white p-8 relative overflow-hidden shadow-xl">
                    <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-pink/20 rounded-full blur-2xl pointer-events-none"></div>

                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-pink text-xs font-semibold mb-4">Visi HIMA Kebidanan</span>
                    <h3 class="text-xl font-bold mb-4 leading-snug text-white">
                        Menuju HIMA Kebidanan yang Unggul & Berintegritas
                    </h3>
                    <blockquote class="text-sm text-white/80 leading-relaxed italic border-l-2 border-pink pl-4 mb-6">
                        "{{ $profil->visi ?? 'Visi HIMA Kebidanan dapat diatur oleh pengurus melalui panel admin.' }}"
                    </blockquote>
                    <p class="text-xs text-white/60 leading-relaxed mb-6">
                        Dengan semangat Kabinet Vibidan, kami bertekad mencetak mahasiswa kebidanan yang berdaya saing tinggi, aktif dalam pengabdian kemanusiaan, serta menjunjung tinggi etika profesi kebidanan.
                    </p>
                    <a href="{{ route('tentang') }}"
                       class="btn-pink px-5 py-2.5 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
                        <span>Pelajari Struktur & Misi Lengkap</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECTION: GALERI CUPLIKAN (SWIPER) -->
@if($albumGaleri->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8" data-aos="fade-up">
            <div>
                <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-1">Dokumentasi</span>
                <h2 class="text-2xl font-extrabold text-navy">Galeri Kegiatan</h2>
            </div>
            <a href="{{ route('galeri.index') }}" class="text-xs font-semibold text-pink hover:text-pink-dark inline-flex items-center gap-1">
                <span>Lihat Semua Album</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="swiper swiper-galeri" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper pb-10">
                @foreach($albumGaleri as $al)
                    <div class="swiper-slide h-auto">
                        <a href="{{ route('galeri.show', $al->slug) }}" class="card block group overflow-hidden border border-gray-100">
                            <div class="h-44 img-zoom-container bg-gray-100 relative">
                                @if($al->foto_sampul_url)
                                    <img src="{{ $al->foto_sampul_url }}" alt="{{ $al->nama_album }}" class="img-zoom">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-cream text-navy/30">
                                        <i data-lucide="image" class="w-10 h-10"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-navy/80 via-transparent to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                                <div class="absolute bottom-3 inset-x-3 text-white">
                                    <h4 class="font-bold text-xs line-clamp-1 group-hover:text-pink transition-colors">{{ $al->nama_album }}</h4>
                                    <p class="text-[10px] text-white/70">{{ $al->fotos_count }} Foto</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination-galeri swiper-pagination"></div>
        </div>
    </div>
</section>
@endif

<!-- SECTION: EDUKASI KESEHATAN TERBARU -->
@if($artikelTerbaru->count() > 0)
<section class="py-16 bg-cream/40 border-t border-cream-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10" data-aos="fade-up">
            <div>
                <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-2">Edukasi Ibu & Anak</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Artikel Edukasi Kesehatan</h2>
            </div>
            <a href="{{ route('edukasi.index') }}" class="mt-3 md:mt-0 text-sm font-semibold text-pink hover:text-pink-dark inline-flex items-center gap-1">
                <span>Semua Artikel</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($artikelTerbaru as $art)
                <div class="card bg-white flex flex-col group border border-gray-100" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="img-zoom-container h-44 bg-gray-100 relative">
                        @if($art->gambar)
                            <img src="{{ $art->gambar_url }}" alt="{{ $art->judul }}" class="img-zoom">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-cream text-pink/40">
                                <i data-lucide="heart-pulse" class="w-12 h-12"></i>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 badge-pink text-[11px] shadow-sm">{{ $art->kategori }}</span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-navy text-base group-hover:text-pink transition-colors line-clamp-2 mb-2">
                                <a href="{{ route('edukasi.show', $art->slug) }}">{{ $art->judul }}</a>
                            </h3>
                            <p class="text-gray-600 text-xs line-clamp-3 leading-relaxed mb-4">
                                {{ $art->ringkasan }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                            <span>Penulis: {{ $art->penulis ?? 'Divisi Kominfo' }}</span>
                            <a href="{{ route('edukasi.show', $art->slug) }}" class="text-navy font-semibold inline-flex items-center gap-1 group-hover:text-pink">
                                Baca <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

