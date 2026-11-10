@extends('layouts.admin')

@section('title', 'Kelola Galeri Album')
@section('page-title', 'Galeri & Dokumentasi Kegiatan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.album.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama album..."
                   class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">
            <button type="submit" class="btn-navy text-xs px-3.5 py-2 rounded-xl">Cari</button>
        </form>

        <a href="{{ route('admin.album.create') }}" class="btn-pink text-xs px-4 py-2.5 rounded-xl font-semibold shadow-sm inline-flex items-center gap-1.5 w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Album Baru</span>
        </a>
    </div>

    <!-- Grid Album -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($album as $al)
            <div class="admin-card p-0 overflow-hidden flex flex-col justify-between group">
                <div>
                    <div class="h-44 bg-gray-100 relative overflow-hidden">
                        @if($al->foto_sampul_url)
                            <img src="{{ $al->foto_sampul_url }}" alt="{{ $al->nama_album }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-cream text-navy/30">
                                <i data-lucide="image" class="w-10 h-10"></i>
                            </div>
                        @endif
                        <span class="absolute bottom-2 right-2 bg-navy/80 text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                            {{ $al->fotos_count }} Foto
                        </span>
                    </div>

                    <div class="p-4">
                        <span class="text-[10px] text-gray-400 block mb-1">
                            {{ $al->tanggal_kegiatan ? $al->tanggal_kegiatan->translatedFormat('d M Y') : '-' }}
                        </span>
                        <h4 class="font-bold text-navy text-sm line-clamp-1 mb-1">{{ $al->nama_album }}</h4>
                        <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">{{ $al->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                    </div>
                </div>

                <div class="p-4 pt-0 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('admin.album.show', $al) }}" class="btn-navy text-xs px-3 py-1.5 rounded-lg inline-flex items-center gap-1">
                        <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                        <span>Kelola Foto</span>
                    </a>

                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.album.edit', $al) }}" class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200" title="Edit Album">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                        </a>
                        <form action="{{ route('admin.album.destroy', $al) }}" method="POST" class="inline" onsubmit="return confirm('Hapus album beserta seluruh foto di dalamnya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-400">Belum ada album galeri.</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $album->links() }}
    </div>

</div>

@endsection

