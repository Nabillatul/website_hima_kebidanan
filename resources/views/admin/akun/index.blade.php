@extends('layouts.admin')

@section('title', 'Pengaturan Akun Admin')
@section('page-title', 'Pengaturan Akun & Manajemen Regenerasi Admin')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-6xl">

    <!-- Ubah Password Akun Sendiri (6 cols) -->
    <div class="lg:col-span-6 space-y-4">
        <div class="admin-card">
            <h3 class="font-bold text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2 pb-3 border-b border-gray-100">
                <i data-lucide="key" class="w-4 h-4 text-pink"></i>
                <span>Ganti Kata Sandi Saya</span>
            </h3>

            <form action="{{ route('admin.akun.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label">Password Saat Ini <span class="text-pink">*</span></label>
                    <input type="password" name="password_lama" required placeholder="••••••••" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Password Baru (Min. 8 karakter) <span class="text-pink">*</span></label>
                    <input type="password" name="password" required placeholder="••••••••" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Konfirmasi Password Baru <span class="text-pink">*</span></label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••" class="form-input text-xs">
                </div>

                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold shadow-sm w-full justify-center">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>

    <!-- Tambah Admin Baru (Regenerasi Pengurus Kominfo) (6 cols) -->
    <div class="lg:col-span-6 space-y-4">
        <div class="admin-card">
            <h3 class="font-bold text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2 pb-3 border-b border-gray-100">
                <i data-lucide="user-plus" class="w-4 h-4 text-pink"></i>
                <span>Tambah Admin Baru (Regenerasi Divisi Kominfo)</span>
            </h3>

            <form action="{{ route('admin.akun.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="form-label">Nama Admin Baru <span class="text-pink">*</span></label>
                    <input type="text" name="name" required placeholder="cth: Nayla Amani" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Alamat Email <span class="text-pink">*</span></label>
                    <input type="email" name="email" required placeholder="admin.baru@hima-kebidanan.test" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Password Awal (Min. 8 karakter) <span class="text-pink">*</span></label>
                    <input type="password" name="password" required placeholder="••••••••" class="form-input text-xs">
                </div>

                <button type="submit" class="btn-pink text-xs px-5 py-2.5 rounded-xl font-semibold shadow-sm w-full justify-center">
                    Buat Akun Admin
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Semua Akun Admin (12 cols) -->
    <div class="lg:col-span-12">
        <div class="admin-card overflow-hidden p-0">
            <div class="p-4 border-b border-gray-100">
                <h3 class="font-bold text-navy text-sm uppercase tracking-wider">Daftar Admin Aktif</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100 text-slate-700 font-semibold uppercase tracking-wider text-[11px] border-b border-gray-200">
                        <tr>
                            <th class="py-3 px-4">Nama Admin</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Role</th>
                            <th class="py-3 px-4">Terdaftar</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($adminList as $adm)
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3 px-4 font-bold text-navy flex items-center gap-2">
                                    <span>{{ $adm->name }}</span>
                                    @if($adm->id === auth()->id())
                                        <span class="badge-pink text-[10px]">Anda</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-gray-600 font-mono">{{ $adm->email }}</td>
                                <td class="py-3 px-4">
                                    <span class="badge-navy text-[10px] uppercase">{{ $adm->role }}</span>
                                </td>
                                <td class="py-3 px-4 text-gray-400">{{ $adm->created_at->format('d/m/Y') }}</td>
                                <td class="py-3 px-4 text-right">
                                    @if($adm->id !== auth()->id())
                                        <form action="{{ route('admin.akun.destroy', $adm) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akses admin untuk {{ $adm->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus Admin">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-300 text-[11px] italic">Sedang Login</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

