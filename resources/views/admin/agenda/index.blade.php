@extends('layouts.admin')

@section('title', 'Kelola Agenda')
@section('page-title', 'Daftar Agenda Kegiatan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.agenda.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kegiatan..."
                   class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">

            <select name="status" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none focus:border-navy">
                <option value="">Semua Status</option>
                <option value="akan_datang" {{ request('status') === 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="btn-navy text-xs px-3.5 py-2 rounded-xl">Filter</button>
        </form>

        <a href="{{ route('admin.agenda.create') }}" class="btn-pink text-xs px-4 py-2.5 rounded-xl font-semibold shadow-sm inline-flex items-center gap-1.5 w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Agenda</span>
        </a>
    </div>

    <div class="admin-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-100 text-slate-700 font-semibold uppercase tracking-wider text-[11px] border-b border-gray-200">
                    <tr>
                        <th class="py-3.5 px-4">Nama Kegiatan</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Lokasi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($agenda as $ag)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-navy max-w-xs">{{ $ag->nama_kegiatan }}</td>
                            <td class="py-3.5 px-4 text-gray-700 font-medium">{{ $ag->tanggal->format('d/m/Y') }}</td>
                            <td class="py-3.5 px-4 text-gray-500">{{ $ag->waktu_mulai ?? '-' }} WIB</td>
                            <td class="py-3.5 px-4 text-gray-500">{{ $ag->lokasi ?? '-' }}</td>
                            <td class="py-3.5 px-4">
                                @if($ag->is_selesai)
                                    <span class="status-selesai">Selesai</span>
                                @else
                                    <span class="status-akan-datang">Akan Datang</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.agenda.edit', $ag) }}" class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 hover:text-navy" title="Edit">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <form action="{{ route('admin.agenda.destroy', $ag) }}" method="POST" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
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
                            <td colspan="6" class="py-8 text-center text-gray-400">Belum ada agenda kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $agenda->links() }}
        </div>
    </div>

</div>

@endsection

