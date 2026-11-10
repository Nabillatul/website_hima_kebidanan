@extends('layouts.admin')

@section('title', 'Kotak Masuk Kritik & Saran')
@section('page-title', 'Kotak Masuk Aspirasi, Kritik & Saran')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.kritik-saran.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <select name="kategori" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">
                <option value="">Semua Kategori</option>
                <option value="Kritik" {{ request('kategori') === 'Kritik' ? 'selected' : '' }}>Kritik</option>
                <option value="Saran" {{ request('kategori') === 'Saran' ? 'selected' : '' }}>Saran</option>
                <option value="Pertanyaan" {{ request('kategori') === 'Pertanyaan' ? 'selected' : '' }}>Pertanyaan</option>
            </select>

            <select name="status" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">
                <option value="">Semua Status</option>
                <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Dibaca</option>
                <option value="sudah" {{ request('status') === 'sudah' ? 'selected' : '' }}>Sudah Dibaca</option>
            </select>

            <button type="submit" class="btn-navy text-xs px-3.5 py-2 rounded-xl">Filter</button>
            @if(request()->anyFilled(['kategori', 'status']))
                <a href="{{ route('admin.kritik-saran.index') }}" class="text-xs text-gray-500 hover:text-rose-500">Reset</a>
            @endif
        </form>
    </div>

    <!-- Daftar Pesan -->
    <div class="space-y-3">
        @forelse($kritikSaran as $ks)
            <div class="admin-card p-5 transition-all {{ $ks->sudah_dibaca ? 'bg-white' : 'bg-pink-50/40 border-pink/30 shadow-xs' }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-navy text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($ks->nama, 0, 1)) }}
                        </span>
                        <div>
                            <h4 class="font-bold text-navy text-sm">{{ $ks->nama }}</h4>
                            <p class="text-[11px] text-gray-400">
                                {{ $ks->email ?? 'Anonim / Tanpa Email' }} &bull; {{ $ks->created_at->translatedFormat('d M Y H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <span class="badge-pink text-[10px]">{{ $ks->kategori }}</span>
                        @if($ks->sudah_dibaca)
                            <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full">Sudah Dibaca</span>
                        @else
                            <span class="text-[10px] text-pink font-semibold bg-pink/10 px-2 py-0.5 rounded-full">Pesan Baru</span>
                        @endif
                    </div>
                </div>

                <div class="bg-slate-50 p-3.5 rounded-xl text-xs text-gray-800 leading-relaxed mb-4 whitespace-pre-wrap">
                    {{ $ks->pesan }}
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-xs">
                    <form action="{{ route('admin.kritik-saran.baca', $ks->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="font-semibold text-navy hover:text-pink inline-flex items-center gap-1">
                            <i data-lucide="{{ $ks->sudah_dibaca ? 'eye-off' : 'check' }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $ks->sudah_dibaca ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}</span>
                        </button>
                    </form>

                    <form action="{{ route('admin.kritik-saran.destroy', $ks->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold inline-flex items-center gap-1">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="admin-card p-12 text-center text-gray-400">
                <i data-lucide="inbox" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
                <p class="text-sm">Tidak ada pesan kritik & saran pada kotak masuk ini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $kritikSaran->links() }}
    </div>

</div>

@endsection

