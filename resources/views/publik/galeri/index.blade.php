@extends('layouts.app')

@section('title', 'Galeri Dokumentasi')
@section('meta-description', 'Dokumentasi foto kegiatan dan album kenangan pengurus serta mahasiswa HIMA Kebidanan UPTT.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block" data-aos="fade-down">Dokumentasi & Kenangan</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Galeri Dokumentasi</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Koleksi foto kegiatan, pengabdian masyarakat, seminar, dan momen kebersamaan HIMA Kebidanan Kabinet Vibidan.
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @forelse($album as $item)
                <div class="card overflow-hidden group border border-gray-100 hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 80 }}">
                    <a href="{{ route('galeri.show', $item->slug) }}" class="block">
                        <div class="img-zoom-container h-52 bg-gray-100 relative">
                            @if($item->foto_sampul_url)
                                <img src="{{ $item->foto_sampul_url }}" alt="{{ $item->nama_album }}" class="img-zoom">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-cream text-navy/30">
                                    <i data-lucide="image" class="w-12 h-12"></i>
                                </div>
                            @endif
                            <span class="absolute bottom-3 right-3 bg-navy/80 backdrop-blur-sm text-white px-2.5 py-1 rounded-lg text-xs font-semibold flex items-center gap-1">
                                <i data-lucide="camera" class="w-3.5 h-3.5 text-pink"></i>
                                {{ $item->fotos_count }} Foto
                            </span>
                        </div>
                    </a>

                    <div class="p-5">
                        <div class="text-xs text-gray-400 mb-1 flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            {{ $item->tanggal_kegiatan ? $item->tanggal_kegiatan->translatedFormat('d F Y') : '-' }}
                        </div>
                        <h3 class="font-bold text-navy text-base group-hover:text-pink transition-colors line-clamp-1 mb-2">
                            <a href="{{ route('galeri.show', $item->slug) }}">{{ $item->nama_album }}</a>
                        </h3>
                        @if($item->deskripsi)
                            <p class="text-gray-600 text-xs line-clamp-2 leading-relaxed mb-3">
                                {{ $item->deskripsi }}
                            </p>
                        @endif

                        <a href="{{ route('galeri.show', $item->slug) }}"
                           class="text-xs font-semibold text-pink hover:text-pink-dark inline-flex items-center gap-1 pt-2 border-t border-gray-100 w-full justify-between">
                            <span>Buka Album</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-gray-400">Belum ada album dokumentasi yang ditambahkan.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $album->links() }}
        </div>
    </div>
</section>

@endsection

