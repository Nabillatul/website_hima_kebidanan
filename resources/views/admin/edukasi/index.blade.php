@extends('layouts.admin')

@section('title', 'Kelola Edukasi Kesehatan')
@section('page-title', 'Daftar Artikel Edukasi Kesehatan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.edukasi.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari artikel..."
                   class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">

            <select name="kategori" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">
                <option value="">Semua Kategori</option>
                @foreach(['Kehamilan', 'Persalinan', 'Nifas', 'Bayi Baru Lahir', 'Kesehatan Reproduksi', 'Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-navy text-xs px-3.5 py-2 rounded-xl">Filter</button>
        </form>

        <a href="{{ route('admin.edukasi.create') }}" class="btn-pink text-xs px-4 py-2.5 rounded-xl font-semibold shadow-sm inline-flex items-center gap-1.5 w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tulis Artikel Edukasi</span>
        </a>
    </div>

    <div class="admin-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 font-semibold uppercase tracking-wider text-[11px] border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Judul Artikel</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Penulis</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Tanggal Terbit</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($artikel as $art)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-navy max-w-xs">
                                <a href="{{ route('edukasi.show', $art->slug) }}" target="_blank" class="hover:text-pink transition-colors">
                                    {{ $art->judul }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="badge-pink text-[10px]">{{ $art->kategori }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $art->penulis ?? 'Tim Edukasi' }}</td>
                            <td class="py-3.5 px-4">
                                @if($art->status === 'publish')
                                    <span class="status-publish">Publish</span>
                                @else
                                    <span class="status-draft">Draft</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-gray-500">
                                {{ $art->tanggal_terbit ? $art->tanggal_terbit->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.edukasi.edit', $art) }}" class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 hover:text-navy" title="Edit">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <form action="{{ route('admin.edukasi.destroy', $art) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel edukasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">Belum ada artikel edukasi kesehatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $artikel->links() }}
        </div>
    </div>

</div>

@endsection

