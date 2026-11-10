@extends('layouts.app')

@section('title', 'Kalender Agenda Kegiatan')
@section('meta-description', 'Tampilan kalender bulanan seluruh kegiatan HIMA Kebidanan UPTT.')

@section('content')

@php
    $currentDate = \Carbon\Carbon::createFromDate($tahun, $bulan, 1);
    $prevMonth = $currentDate->copy()->subMonth();
    $nextMonth = $currentDate->copy()->addMonth();

    $daysInMonth = $currentDate->daysInMonth;
    $firstDayOfWeek = $currentDate->copy()->startOfMonth()->dayOfWeekIso; // 1 = Senin, 7 = Minggu
@endphp

<div class="bg-gradient-to-br from-navy-950 via-navy to-navy-900 text-white pt-32 pb-14 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <span class="badge-pink text-xs uppercase tracking-wider font-semibold mb-3 inline-block">Kalender Bulanan</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2">Kalender Kegiatan</h1>
        <p class="text-white/80 text-sm">Jadwal visual agenda HIMA Kebidanan UPTT</p>
    </div>
</div>

<div class="wave-divider" style="background-color: #1e2266;">
    <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-8 md:h-12">
        <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#ffffff"/>
    </svg>
</div>

<section class="py-12 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Navigasi Bulan -->
        <div class="flex items-center justify-between mb-8 bg-cream p-4 sm:p-5 rounded-2xl border border-cream-200">
            <a href="{{ route('agenda.kalender', ['bulan' => $prevMonth->month, 'tahun' => $prevMonth->year]) }}"
               class="btn-navy text-xs px-3.5 py-2 rounded-xl font-semibold inline-flex items-center gap-1">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span class="hidden sm:inline">{{ $prevMonth->translatedFormat('F Y') }}</span>
            </a>

            <div class="text-center">
                <h2 class="text-lg sm:text-xl font-extrabold text-navy">{{ $currentDate->translatedFormat('F Y') }}</h2>
            </div>

            <a href="{{ route('agenda.kalender', ['bulan' => $nextMonth->month, 'tahun' => $nextMonth->year]) }}"
               class="btn-navy text-xs px-3.5 py-2 rounded-xl font-semibold inline-flex items-center gap-1">
                <span class="hidden sm:inline">{{ $nextMonth->translatedFormat('F Y') }}</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <!-- Grid Kalender -->
        <div class="card p-4 sm:p-6 bg-white border border-gray-100 shadow-md">
            <!-- Nama Hari -->
            <div class="grid grid-cols-7 gap-1 text-center font-bold text-xs text-navy py-2 border-b border-gray-100">
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span class="text-pink">Sab</span>
                <span class="text-rose-600">Min</span>
            </div>

            <!-- Tanggal Grid -->
            <div class="grid grid-cols-7 gap-1 sm:gap-2 pt-3">
                <!-- Padding Hari Kosong Sebelum Tanggal 1 -->
                @for($p = 1; $p < $firstDayOfWeek; $p++)
                    <div class="h-20 sm:h-28 bg-gray-50/50 rounded-xl p-1 sm:p-2 text-gray-300 text-xs"></div>
                @endfor

                <!-- Hari-hari dalam bulan ini -->
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $loopDateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                        $eventsOnDay = $agendaBulanIni->filter(function($item) use ($loopDateStr) {
                            return $item->tanggal->format('Y-m-d') === $loopDateStr;
                        });
                        $isToday = $loopDateStr === date('Y-m-d');
                    @endphp

                    <div class="h-20 sm:h-28 rounded-xl p-1 sm:p-2 flex flex-col justify-between transition-colors
                                {{ $isToday ? 'bg-pink-50 border-2 border-pink' : 'bg-slate-50 border border-gray-100 hover:border-navy/30' }}">
                        <span class="text-xs font-bold {{ $isToday ? 'text-pink' : 'text-gray-700' }}">{{ $d }}</span>

                        <div class="space-y-1 overflow-y-auto max-h-16">
                            @foreach($eventsOnDay as $ev)
                                <div class="px-1.5 py-0.5 rounded text-[10px] font-semibold truncate
                                            {{ $ev->is_selesai ? 'bg-gray-200 text-gray-600' : 'bg-navy text-white' }}"
                                     title="{{ $ev->nama_kegiatan }} ({{ $ev->lokasi }})">
                                    {{ $ev->nama_kegiatan }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('agenda.index') }}" class="btn-outline-navy text-xs px-5 py-2.5 rounded-xl font-semibold inline-flex items-center gap-1.5">
                <i data-lucide="list" class="w-4 h-4"></i>
                <span>Kembali ke Tampilan Daftar</span>
            </a>
        </div>

    </div>
</section>

@endsection

