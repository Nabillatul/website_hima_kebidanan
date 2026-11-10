@extends('layouts.app')

@section('title', 'Berita & Pengumuman')
@section('meta-description', 'Pemberitaan, pengumuman resmi, dan publikasi kegiatan HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block" data-aos="fade-down">Pusat Informasi</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Berita & Pengumuman</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Kabar terkini seputar kemahasiswaan kebidanan, liputan kegiatan, dan pengumuman akademik resmi.
        </p>
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Filter & Search Bar -->
        <div class="bg-cream p-4 sm:p-6 rounded-2xl border border-cream-200 mb-10">
            <form action="{{ route('berita.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <!-- Tabs Kategori -->
                <div class="flex items-center gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
                    <a href="{{ route('berita.index', array_merge(request()->except('kategori', 'page'))) }}"
                       class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors
                              {{ !request('kategori') ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                        Semua Kategori
                    </a>
                    <a href="{{ route('berita.index', array_merge(request()->except('page'), ['kategori' => 'Berita'])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors
                              {{ request('kategori') === 'Berita' ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                        Berita
                    </a>
                    <a href="{{ route('berita.index', array_merge(request()->except('page'), ['kategori' => 'Pengumuman'])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors
                              {{ request('kategori') === 'Pengumuman' ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                        Pengumuman
                    </a>
                </div>

                <!-- Input Pencarian -->
                <div class="flex items-center gap-2 w-full md:w-80">
                    <div class="relative w-full">
                        <input type="text" name="cari" value="{{ request('cari') }}"
                               placeholder="Cari berita atau pengumuman..."
                               class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 focus:border-navy focus:ring-2 focus:ring-navy/20 outline-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5"></i>
                    </div>
                    <button type="submit" class="btn-navy text-xs px-4 py-2 rounded-xl font-semibold flex-shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['cari', 'kategori']))
                        <a href="{{ route('berita.index') }}" class="p-2 text-gray-500 hover:text-rose-500 text-xs" title="Reset filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Grid Berita (8 cols) -->
            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($berita as $item)
                        <div class="card flex flex-col group border border-gray-100 hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 80 }}">
                            <div class="img-zoom-container h-48 bg-gray-100 relative">
                                @if($item->gambar)
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="img-zoom">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-cream text-navy/30">
                                        <i data-lucide="newspaper" class="w-12 h-12"></i>
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 badge-navy shadow-sm">{{ $item->kategori }}</span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-navy text-base group-hover:text-pink transition-colors line-clamp-2 mb-2">
                                        <a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a>
                                    </h3>
                                    <p class="text-gray-600 text-xs line-clamp-3 leading-relaxed mb-4">
                                        {{ $item->ringkasan }}
                                    </p>
                                </div>
                                <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="calendar" class="w-3 h-3"></i>
                                        {{ $item->tanggal_terbit ? $item->tanggal_terbit->translatedFormat('d M Y') : '-' }}
                                    </span>
                                    <a href="{{ route('berita.show', $item->slug) }}" class="text-navy font-semibold inline-flex items-center gap-1 group-hover:text-pink">
                                        <span>Baca</span>
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center text-gray-400">
                            <i data-lucide="inbox" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                            <p>Tidak ada berita atau pengumuman yang sesuai dengan pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $berita->links() }}
                </div>
            </div>

            <!-- Sidebar Arsip & Info (4 cols) -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Arsip Bulanan -->
                <div class="card p-6 bg-cream/40 border border-cream-200">
                    <h3 class="font-bold text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i data-lucide="archive" class="w-4 h-4 text-pink"></i>
                        <span>Arsip Publikasi</span>
                    </h3>
                    @if(isset($arsip) && $arsip->count() > 0)
                        <ul class="space-y-2 text-xs">
                            @foreach($arsip as $a)
                                @php
                                    $namaBulan = \Carbon\Carbon::createFromDate($a->tahun, $a->bulan, 1)->translatedFormat('F Y');
                                @endphp
                                <li class="flex items-center justify-between py-1.5 border-b border-cream-200 last:border-0 text-gray-600">
                                    <span>{{ $namaBulan }}</span>
                                    <span class="badge-cream font-bold">{{ $a->total }} berita</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs text-gray-400">Belum ada rekaman arsip lampau.</p>
                    @endif
                </div>

                <!-- Bagikan Informasi -->
                <div class="card p-6 bg-gradient-to-br from-navy to-navy-900 text-white text-center">
                    <div class="w-10 h-10 mx-auto mb-3 bg-white/10 rounded-xl flex items-center justify-center text-pink">
                        <i data-lucide="share-2" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-bold text-sm mb-1">Informasi Terpadu</h4>
                    <p class="text-xs text-white/70 leading-relaxed mb-4">
                        Kini seluruh informasi resmi HIMA Kebidanan terpusat di website ini dan dapat dibagikan langsung ke grup WhatsApp Anda.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection

