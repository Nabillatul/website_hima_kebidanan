@extends('layouts.app')

@section('title', $album->nama_album)
@section('meta-description', $album->deskripsi ?? 'Dokumentasi album kegiatan HIMA Kebidanan UPTT.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-14 relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block">Album Foto</span>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-3 leading-tight">{{ $album->nama_album }}</h1>
        <div class="flex items-center justify-center gap-4 text-xs text-white/70">
            @if($album->tanggal_kegiatan)
                <span class="flex items-center gap-1">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-pink"></i>
                    {{ $album->tanggal_kegiatan->translatedFormat('d F Y') }}
                </span>
                <span>&bull;</span>
            @endif
            <span>{{ $album->fotos->count() }} Dokumentasi Foto</span>
        </div>
        @if($album->deskripsi)
            <p class="text-white/80 text-xs sm:text-sm mt-3 max-w-xl mx-auto">{{ $album->deskripsi }}</p>
        @endif
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Grid Foto dengan Lightbox -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($album->fotos as $foto)
                <div class="card overflow-hidden group border border-gray-100 hover:shadow-lg transition-all" data-aos="fade-up">
                    <a href="#"
                       data-lightbox="{{ $foto->url }}"
                       data-caption="{{ $foto->caption ?? $album->nama_album }}"
                       class="block relative aspect-square overflow-hidden bg-gray-100">
                        <img src="{{ $foto->url }}" alt="{{ $foto->caption ?? $album->nama_album }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             loading="lazy">
                        <div class="absolute inset-0 bg-navy/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                            <i data-lucide="zoom-in" class="w-7 h-7"></i>
                        </div>
                    </a>
                    @if($foto->caption)
                        <div class="p-2.5 text-[11px] text-gray-600 bg-white truncate">
                            {{ $foto->caption }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-gray-400">
                    <i data-lucide="image-off" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                    <p class="text-sm">Belum ada foto yang diunggah ke album ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12 pt-6 border-t border-gray-100 flex items-center justify-between">
            <a href="{{ route('galeri.index') }}" class="btn-outline-navy text-xs px-4 py-2 rounded-xl font-semibold inline-flex items-center gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Semua Album</span>
            </a>
        </div>

    </div>
</section>

@endsection

