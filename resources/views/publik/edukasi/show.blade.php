@extends('layouts.app')

@section('title', $artikel->judul)
@section('meta-description', Str::limit(strip_tags($artikel->isi), 150))

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-14 relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block">{{ $artikel->kategori }}</span>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-4 leading-tight">{{ $artikel->judul }}</h1>
        <div class="flex items-center justify-center gap-4 text-xs text-white/70">
            <span class="flex items-center gap-1.5">
                <i data-lucide="calendar" class="w-3.5 h-3.5 text-pink"></i>
                {{ $artikel->tanggal_terbit ? $artikel->tanggal_terbit->translatedFormat('d F Y') : '-' }}
            </span>
            <span>&bull;</span>
            <span class="flex items-center gap-1.5">
                <i data-lucide="user" class="w-3.5 h-3.5 text-pink"></i>
                {{ $artikel->penulis ?? 'Tim Edukasi HIMA Kebidanan' }}
            </span>
        </div>
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Artikel Utama (8 cols) -->
            <div class="lg:col-span-8">
                @if($artikel->gambar)
                    <div class="rounded-3xl overflow-hidden mb-8 shadow-md">
                        <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="w-full max-h-[450px] object-cover">
                    </div>
                @endif

                <div class="prose-hima text-gray-800 leading-relaxed text-sm sm:text-base space-y-4">
                    {!! $artikel->isi !!}
                </div>

                <!-- Kolom Sumber / Referensi -->
                @if($artikel->sumber_referensi)
                    <div class="mt-10 p-6 rounded-2xl bg-cream border border-cream-300">
                        <h4 class="font-bold text-navy text-xs uppercase tracking-wider mb-2 flex items-center gap-2">
                            <i data-lucide="bookmark" class="w-4 h-4 text-pink"></i>
                            <span>Sumber & Referensi Medis</span>
                        </h4>
                        <div class="text-xs text-gray-700 leading-relaxed whitespace-pre-line font-mono">
                            {{ $artikel->sumber_referensi }}
                        </div>
                    </div>
                @endif

                <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('edukasi.index') }}" class="btn-outline-navy text-xs px-4 py-2 rounded-xl font-semibold inline-flex items-center gap-1.5">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Kembali ke Indeks Edukasi</span>
                    </a>
                </div>
            </div>

            <!-- Sidebar Artikel Terkait (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="card p-6 bg-cream/40 border border-cream-200">
                    <h3 class="font-bold text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i data-lucide="book-heart" class="w-4 h-4 text-pink"></i>
                        <span>Topik Terkait</span>
                    </h3>
                    <div class="space-y-4">
                        @forelse($artikelTerkait as $terkait)
                            <a href="{{ route('edukasi.show', $terkait->slug) }}" class="block group border-b border-cream-200 pb-3 last:border-0 last:pb-0">
                                <h4 class="font-bold text-xs text-navy group-hover:text-pink transition-colors line-clamp-2 leading-snug">{{ $terkait->judul }}</h4>
                                <p class="text-[11px] text-gray-400 mt-1 flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3"></i>
                                    {{ $terkait->tanggal_terbit ? $terkait->tanggal_terbit->translatedFormat('d M Y') : '-' }}
                                </p>
                            </a>
                        @empty
                            <p class="text-xs text-gray-400">Tidak ada artikel terkait dalam kategori ini.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card p-6 bg-navy text-white text-center">
                    <div class="w-10 h-10 mx-auto mb-3 bg-white/10 rounded-xl flex items-center justify-center text-pink">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-2">Penting Diketahui</h4>
                    <p class="text-[11px] text-white/70 leading-relaxed">
                        Artikel edukasi ini ditujukan untuk peningkatan literasi kesehatan umum. Untuk diagnosis dan penanganan klinis, konsultasikan langsung dengan bidan atau dokter terdekat.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

