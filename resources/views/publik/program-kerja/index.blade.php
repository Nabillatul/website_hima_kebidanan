@extends('layouts.app')

@section('title', 'Program Kerja')
@section('meta-description', 'Daftar program kerja unggulan HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai Kabinet Vibidan.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3" data-aos="fade-down">Aksi Nyata</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Program Kerja</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Inisiatif kegiatan sosial, kemanusiaan, edukasi remaja, dan penguatan kompetensi mahasiswa kebidanan.
        </p>
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($proker as $item)
                <div class="card flex flex-col group border border-gray-100 hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="img-zoom-container h-52 bg-gray-100 relative">
                        @if($item->gambar)
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="img-zoom">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-cream text-navy/30">
                                <i data-lucide="briefcase" class="w-12 h-12"></i>
                            </div>
                        @endif
                        @if($item->bidang)
                            <span class="absolute top-3 left-3 badge-navy shadow-sm">{{ $item->bidang }}</span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-navy text-lg group-hover:text-pink transition-colors line-clamp-2 mb-2">
                                <a href="{{ route('program-kerja.show', $item->slug) }}">{{ $item->judul }}</a>
                            </h3>
                            <p class="text-gray-600 text-xs sm:text-sm line-clamp-3 leading-relaxed mb-4">
                                {{ $item->ringkasan }}
                            </p>
                        </div>
                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-400 font-medium">Kabinet Vibidan</span>
                            <a href="{{ route('program-kerja.show', $item->slug) }}"
                               class="btn-pink text-xs px-3.5 py-1.5 rounded-lg inline-flex items-center gap-1 font-semibold">
                                <span>Selengkapnya</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-400">Belum ada program kerja yang dipublikasikan.</div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $proker->links() }}
        </div>
    </div>
</section>

@endsection

