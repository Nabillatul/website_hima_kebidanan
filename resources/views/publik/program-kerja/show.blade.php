@extends('layouts.app')

@section('title', $proker->judul)
@section('meta-description', Str::limit(strip_tags($proker->ringkasan ?? $proker->deskripsi), 150))

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-14 relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        @if($proker->bidang)
            <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block">Divisi {{ $proker->bidang }}</span>
        @endif
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-4 leading-tight">{{ $proker->judul }}</h1>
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

            <!-- Detail Utama (8 cols) -->
            <div class="lg:col-span-8">
                @if($proker->gambar)
                    <div class="rounded-3xl overflow-hidden mb-8 shadow-md">
                        <img src="{{ $proker->gambar_url }}" alt="{{ $proker->judul }}" class="w-full max-h-[450px] object-cover">
                    </div>
                @endif

                @if($proker->ringkasan)
                    <div class="p-5 bg-cream rounded-2xl border-l-4 border-pink mb-8 text-gray-700 font-medium text-sm sm:text-base leading-relaxed">
                        {{ $proker->ringkasan }}
                    </div>
                @endif

                <div class="prose-hima text-gray-800 leading-relaxed space-y-4">
                    {!! $proker->deskripsi !!}
                </div>

                <div class="mt-10 pt-6 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('program-kerja.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy hover:text-pink">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Kembali ke Daftar Proker</span>
                    </a>
                </div>
            </div>

            <!-- Sidebar Proker Lainnya (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <div class="card p-6 bg-cream/50 border border-cream-200">
                    <h3 class="font-bold text-navy text-base mb-4 flex items-center gap-2">
                        <i data-lucide="briefcase" class="w-4 h-4 text-pink"></i>
                        Program Kerja Lainnya
                    </h3>
                    <div class="space-y-4">
                        @foreach($prokerLainnya as $lain)
                            <a href="{{ route('program-kerja.show', $lain->slug) }}" class="block group">
                                <h4 class="font-bold text-xs text-navy group-hover:text-pink transition-colors line-clamp-2">{{ $lain->judul }}</h4>
                                <p class="text-[11px] text-gray-500 line-clamp-1 mt-0.5">{{ $lain->bidang }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="card p-6 bg-navy text-white text-center">
                    <h4 class="font-bold text-sm mb-2">Ingin Berkolaborasi?</h4>
                    <p class="text-xs text-white/70 mb-4 leading-relaxed">Sampaikan ide kemitraan atau dukungan kegiatan Anda melalui kontak kami.</p>
                    <a href="{{ route('kontak.index') }}" class="btn-pink text-xs px-4 py-2 rounded-xl font-semibold inline-block">Hubungi Kami</a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

