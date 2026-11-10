@extends('layouts.app')

@section('title', $berita->judul)
@section('meta-description', Str::limit(strip_tags($berita->isi), 150))

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-14 relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block">{{ $berita->kategori }}</span>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-4 leading-tight">{{ $berita->judul }}</h1>
        <div class="flex items-center justify-center gap-4 text-xs text-white/70">
            <span class="flex items-center gap-1.5">
                <i data-lucide="calendar" class="w-3.5 h-3.5 text-pink"></i>
                {{ $berita->tanggal_terbit ? $berita->tanggal_terbit->translatedFormat('l, d F Y') : '-' }}
            </span>
            <span>&bull;</span>
            <span class="flex items-center gap-1.5">
                <i data-lucide="user" class="w-3.5 h-3.5 text-pink"></i>
                {{ $berita->user->name ?? 'Divisi Kominfo' }}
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

            <!-- Isi Berita (8 cols) -->
            <div class="lg:col-span-8">
                @if($berita->gambar)
                    <div class="rounded-3xl overflow-hidden mb-8 shadow-md">
                        <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" class="w-full max-h-[480px] object-cover">
                    </div>
                @endif

                <div class="prose-hima text-gray-800 leading-relaxed text-sm sm:text-base space-y-4">
                    {!! $berita->isi !!}
                </div>

                <!-- Bagikan ke WhatsApp -->
                <div class="mt-10 p-6 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h4 class="font-bold text-emerald-900 text-sm">Bagikan ke Rekan Mahasiswa</h4>
                        <p class="text-xs text-emerald-700">Teruskan kabar ini langsung ke grup WhatsApp atau kontak Anda.</p>
                    </div>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-md transition-all">
                        <i data-lucide="share-2" class="w-4 h-4"></i>
                        <span>Bagikan ke WhatsApp</span>
                    </a>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy hover:text-pink">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Kembali ke Indeks Berita</span>
                    </a>
                </div>
            </div>

            <!-- Sidebar Berita Terkait (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="card p-6 bg-cream/40 border border-cream-200">
                    <h3 class="font-bold text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i data-lucide="newspaper" class="w-4 h-4 text-pink"></i>
                        <span>Berita Terkait</span>
                    </h3>
                    <div class="space-y-4">
                        @forelse($beritaTerkait as $terkait)
                            <a href="{{ route('berita.show', $terkait->slug) }}" class="block group border-b border-cream-200 pb-3 last:border-0 last:pb-0">
                                <h4 class="font-bold text-xs text-navy group-hover:text-pink transition-colors line-clamp-2 leading-snug">{{ $terkait->judul }}</h4>
                                <p class="text-[11px] text-gray-400 mt-1 flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3"></i>
                                    {{ $terkait->tanggal_terbit ? $terkait->tanggal_terbit->translatedFormat('d M Y') : '-' }}
                                </p>
                            </a>
                        @empty
                            <p class="text-xs text-gray-400">Tidak ada berita terkait lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

