@extends('layouts.app')

@section('title', 'Agenda Kegiatan')
@section('meta-description', 'Jadwal lengkap kegiatan, rapat koordinasi, seminar, dan pengabdian masyarakat HIMA Kebidanan UPTT.')

@section('content')

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block" data-aos="fade-down">Kalender & Rencana</span>
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-aos="fade-up">Agenda Kegiatan</h1>
        <p class="text-white/80 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed" data-aos="fade-up" data-aos-delay="200">
            Daftar kegiatan HIMA Kebidanan Kabinet Vibidan yang akan datang dan telah terlaksana.
        </p>
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<section class="py-12 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Navigation Tabs & Calendar Link -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 bg-cream p-4 rounded-2xl border border-cream-200">
            <div class="flex items-center gap-2">
                <a href="{{ route('agenda.index') }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                    Semua
                </a>
                <a href="{{ route('agenda.index', ['status' => 'akan_datang']) }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold {{ request('status') === 'akan_datang' ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                    Akan Datang
                </a>
                <a href="{{ route('agenda.index', ['status' => 'selesai']) }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold {{ request('status') === 'selesai' ? 'bg-navy text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-cream-200' }}">
                    Selesai
                </a>
            </div>

            <a href="{{ route('agenda.kalender') }}"
               class="btn-pink text-xs px-4 py-2 rounded-xl font-semibold inline-flex items-center gap-1.5 shadow-sm">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                <span>Tampilan Kalender Bulanan</span>
            </a>
        </div>

        <!-- Agenda List -->
        <div class="space-y-4">
            @forelse($agenda as $item)
                <div class="card p-5 sm:p-6 bg-white border border-gray-100 hover:border-pink/30 flex flex-col sm:flex-row items-start sm:items-center gap-5 transition-all" data-aos="fade-up">

                    <!-- Box Tanggal -->
                    <div class="flex-shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-navy to-navy-800 text-white flex flex-col items-center justify-center shadow-md">
                        <span class="text-xl sm:text-2xl font-extrabold leading-none">{{ $item->tanggal->format('d') }}</span>
                        <span class="text-[10px] uppercase font-bold text-pink tracking-widest mt-1">{{ $item->tanggal->translatedFormat('M Y') }}</span>
                    </div>

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            @if($item->is_selesai)
                                <span class="status-selesai">Selesai</span>
                            @else
                                <span class="status-akan-datang">Akan Datang</span>
                            @endif
                            @if($item->waktu_mulai)
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-pink"></i>
                                    {{ $item->waktu_mulai }} @if($item->waktu_selesai) - {{ $item->waktu_selesai }} @endif WIB
                                </span>
                            @endif
                        </div>

                        <h3 class="font-bold text-navy text-base sm:text-lg mb-1 leading-snug">{{ $item->nama_kegiatan }}</h3>

                        <p class="text-xs text-gray-500 flex items-center gap-1.5 mb-2">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-pink flex-shrink-0"></i>
                            <span>{{ $item->lokasi ?? 'Lokasi belum ditentukan' }}</span>
                        </p>

                        @if($item->keterangan)
                            <p class="text-xs text-gray-600 leading-relaxed mb-2">{{ $item->keterangan }}</p>
                        @endif

                        @if($item->persyaratan_peserta)
                            <div class="mt-2 p-3 rounded-xl bg-cream/70 border border-cream-200 text-[11px] text-gray-700">
                                <span class="font-bold text-navy">Syarat Peserta:</span> {{ $item->persyaratan_peserta }}
                            </div>
                        @endif
                    </div>

                </div>
            @empty
                <div class="card p-12 bg-white text-center text-gray-400">
                    <i data-lucide="calendar-x" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
                    <p class="text-sm">Tidak ada agenda pada kategori yang dipilih.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $agenda->links() }}
        </div>

    </div>
</section>

@endsection

