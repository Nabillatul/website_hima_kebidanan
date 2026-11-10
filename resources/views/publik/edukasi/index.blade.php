@extends('layouts.app')

@section('title', 'Edukasi Kesehatan Ibu & Anak')
@section('meta-description', 'Pusat edukasi kesehatan kebidanan seputar kehamilan, persalinan, nifas, bayi baru lahir, dan kesehatan reproduksi.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block" data-aos="fade-down">Pojok Edukasi</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Edukasi Kesehatan Kebidanan</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Informasi kesehatan berbasis bukti ilmiah untuk remaja, calon ibu, ibu hamil, nifas, dan keluarga.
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

        <!-- Filter Kategori & Search -->
        <div class="bg-cream p-4 sm:p-6 rounded-2xl border border-cream-200 mb-10">
            <form action="{{ route('edukasi.index') }}" method="GET" class="space-y-4">
                <div class="flex items-center gap-2 overflow-x-auto pb-2">
                    <a href="{{ route('edukasi.index', array_merge(request()->except('kategori', 'page'))) }}"
                       class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors
                              {{ !request('kategori') ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                        Semua Kategori
                    </a>
                    @foreach($kategoriList as $kat)
                        <a href="{{ route('edukasi.index', array_merge(request()->except('page'), ['kategori' => $kat])) }}"
                           class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors
                                  {{ request('kategori') === $kat ? 'bg-pink text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                            {{ $kat }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-3 max-w-md">
                    <div class="relative w-full">
                        <input type="text" name="cari" value="{{ request('cari') }}"
                               placeholder="Cari topik kesehatan..."
                               class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 focus:border-navy focus:ring-2 focus:ring-navy/20 outline-none">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5"></i>
                    </div>
                    <button type="submit" class="btn-navy text-xs px-4 py-2 rounded-xl font-semibold flex-shrink-0">
                        Cari Artikel
                    </button>
                    @if(request()->anyFilled(['cari', 'kategori']))
                        <a href="{{ route('edukasi.index') }}" class="p-2 text-gray-500 hover:text-rose-500 text-xs" title="Reset filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Grid Artikel -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($artikel as $item)
                <div class="card flex flex-col group border border-gray-100 hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 80 }}">
                    <div class="img-zoom-container h-48 bg-gray-100 relative">
                        @if($item->gambar)
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="img-zoom">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-cream text-pink/40">
                                <i data-lucide="heart-pulse" class="w-12 h-12"></i>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 badge-pink text-[11px] shadow-sm">{{ $item->kategori }}</span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-navy text-base group-hover:text-pink transition-colors line-clamp-2 mb-2 leading-snug">
                                <a href="{{ route('edukasi.show', $item->slug) }}">{{ $item->judul }}</a>
                            </h3>
                            <p class="text-gray-600 text-xs line-clamp-3 leading-relaxed mb-4">
                                {{ $item->ringkasan }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                            <span>{{ $item->penulis ?? 'Tim Edukasi HIMA' }}</span>
                            <a href="{{ route('edukasi.show', $item->slug) }}"
                               class="text-navy font-semibold inline-flex items-center gap-1 group-hover:text-pink">
                                <span>Selengkapnya</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-gray-400">
                    <i data-lucide="book-open" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                    <p class="text-sm">Belum ada artikel edukasi pada kategori ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $artikel->links() }}
        </div>

    </div>
</section>

@endsection

