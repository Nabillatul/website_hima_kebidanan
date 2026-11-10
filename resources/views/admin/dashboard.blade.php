@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Ringkasan Dashboard')

@section('content')

<!-- Stat Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Berita</span>
            <i data-lucide="newspaper" class="w-4 h-4 text-navy"></i>
        </div>
        <p class="text-2xl font-extrabold text-navy">{{ $stats['berita'] }}</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Agenda</span>
            <i data-lucide="calendar" class="w-4 h-4 text-pink"></i>
        </div>
        <p class="text-2xl font-extrabold text-pink">{{ $stats['agenda'] }}</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Album</span>
            <i data-lucide="image" class="w-4 h-4 text-navy"></i>
        </div>
        <p class="text-2xl font-extrabold text-navy">{{ $stats['album'] }}</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Edukasi</span>
            <i data-lucide="book-heart" class="w-4 h-4 text-pink"></i>
        </div>
        <p class="text-2xl font-extrabold text-pink">{{ $stats['artikel'] }}</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Pesan Baru</span>
            <i data-lucide="mail" class="w-4 h-4 text-rose-500"></i>
        </div>
        <p class="text-2xl font-extrabold text-rose-600">{{ $stats['kritik_baru'] }}</p>
    </div>

    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-500 uppercase">Pengurus</span>
            <i data-lucide="users" class="w-4 h-4 text-navy"></i>
        </div>
        <p class="text-2xl font-extrabold text-navy">{{ $stats['pengurus'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

    <!-- Kritik & Saran Terbaru (7 cols) -->
    <div class="lg:col-span-7 space-y-4">
        <div class="admin-card">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                <h3 class="font-bold text-sm text-navy uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="inbox" class="w-4 h-4 text-pink"></i>
                    <span>Kritik & Saran Terbaru</span>
                </h3>
                <a href="{{ route('admin.kritik-saran.index') }}" class="text-xs font-semibold text-pink hover:underline">Semua Pesan</a>
            </div>

            <div class="space-y-3">
                @forelse($kritikTerbaru as $kt)
                    <div class="p-3.5 rounded-xl border border-gray-100 {{ $kt->sudah_dibaca ? 'bg-slate-50' : 'bg-pink-50/50 border-pink/20' }}">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-xs text-navy">{{ $kt->nama }}</span>
                            <span class="badge-pink text-[10px]">{{ $kt->kategori }}</span>
                        </div>
                        <p class="text-xs text-gray-600 line-clamp-2">{{ $kt->pesan }}</p>
                        <p class="text-[10px] text-gray-400 mt-2">{{ $kt->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-6">Belum ada kritik & saran masuk.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Agenda Terdekat (5 cols) -->
    <div class="lg:col-span-5 space-y-4">
        <div class="admin-card">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                <h3 class="font-bold text-sm text-navy uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-pink"></i>
                    <span>Agenda Mendatang</span>
                </h3>
                <a href="{{ route('admin.agenda.index') }}" class="text-xs font-semibold text-pink hover:underline">Kelola Agenda</a>
            </div>

            <div class="space-y-3">
                @forelse($agendaTerdekat as $agd)
                    <div class="p-3 rounded-xl border border-gray-100 flex items-start gap-3">
                        <div class="w-12 h-12 rounded-xl bg-navy text-white text-center flex flex-col justify-center flex-shrink-0">
                            <span class="font-extrabold text-sm leading-none">{{ $agd->tanggal->format('d') }}</span>
                            <span class="text-[9px] uppercase font-bold text-pink">{{ $agd->tanggal->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-xs text-navy truncate">{{ $agd->nama_kegiatan }}</h4>
                            <p class="text-[11px] text-gray-500 truncate">{{ $agd->lokasi ?? '-' }}</p>
                            <span class="text-[10px] font-semibold text-pink">{{ $agd->waktu_mulai ?? '' }} WIB</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-6">Tidak ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

@endsection

