@extends('layouts.admin')

@section('title', 'Kelola Pengurus')
@section('page-title', 'Daftar Pengurus HIMA Kebidanan')

@section('content')

<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Search & Filter -->
        <form action="{{ route('admin.pengurus.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, jabatan, NIM..."
                   class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">

            <select name="bidang" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">
                <option value="">Semua Bidang</option>
                @foreach(['Pengurus Inti', 'Kominfo', 'SosMas', 'MinBa'] as $b)
                    <option value="{{ $b }}" {{ request('bidang') === $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-navy text-xs px-3.5 py-2 rounded-xl">Filter</button>
            @if(request()->anyFilled(['cari', 'bidang']))
                <a href="{{ route('admin.pengurus.index') }}" class="text-xs text-gray-500 hover:text-rose-500">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.pengurus.create') }}" class="btn-pink text-xs px-4 py-2.5 rounded-xl font-semibold shadow-sm inline-flex items-center gap-1.5 w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Pengurus</span>
        </a>
    </div>

    <!-- Table -->
    <div class="admin-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 font-semibold uppercase tracking-wider text-[11px] border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Pengurus</th>
                        <th class="py-3.5 px-4">Jabatan</th>
                        <th class="py-3.5 px-4">Bidang</th>
                        <th class="py-3.5 px-4">NIM</th>
                        <th class="py-3.5 px-4">Smt</th>
                        <th class="py-3.5 px-4">Urutan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengurus as $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full overflow-hidden bg-cream flex-shrink-0 border border-gray-200">
                                    @if($p->foto_url)
                                        <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center font-bold text-navy text-xs">
                                            {{ $p->inisial }}
                                        </div>
                                    @endif
                                </div>
                                <span class="font-bold text-navy text-xs">{{ $p->nama }}</span>
                            </td>
                            <td class="py-3 px-4 text-gray-700 font-medium">{{ $p->jabatan }}</td>
                            <td class="py-3 px-4">
                                <span class="badge-cream text-[10px] font-semibold">{{ $p->bidang }}</span>
                            </td>
                            <td class="py-3 px-4 text-gray-500 font-mono">{{ $p->nim ?? '-' }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $p->semester ?? '-' }}</td>
                            <td class="py-3 px-4 text-gray-400">{{ $p->urutan }}</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.pengurus.edit', $p) }}" class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 hover:text-navy" title="Edit">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <form action="{{ route('admin.pengurus.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengurus ini?')">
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
                            <td colspan="7" class="py-8 text-center text-gray-400">Belum ada data pengurus.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $pengurus->links() }}
        </div>
    </div>

</div>

@endsection

