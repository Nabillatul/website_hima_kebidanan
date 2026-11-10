@extends('layouts.admin')

@section('title', $pengurus ? 'Edit Pengurus' : 'Tambah Pengurus')
@section('page-title', $pengurus ? 'Ubah Data Pengurus' : 'Tambah Pengurus Baru')

@section('content')

<div class="max-w-2xl">
    <div class="admin-card">
        <form action="{{ $pengurus ? route('admin.pengurus.update', $pengurus) : route('admin.pengurus.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($pengurus)
                @method('PUT')
            @endif

            <div>
                <label class="form-label">Nama Lengkap <span class="text-pink">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $pengurus->nama ?? '') }}" required class="form-input text-xs" placeholder="cth: Salsa Avrilia Sabri">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Jabatan <span class="text-pink">*</span></label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pengurus->jabatan ?? '') }}" required class="form-input text-xs" placeholder="cth: Ketua / Anggota">
                </div>

                <div>
                    <label class="form-label">Bidang / Divisi <span class="text-pink">*</span></label>
                    <select name="bidang" required class="form-input text-xs">
                        @foreach(['Pengurus Inti', 'Kominfo', 'SosMas', 'MinBa'] as $b)
                            <option value="{{ $b }}" {{ old('bidang', $pengurus->bidang ?? '') === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" name="nim" value="{{ old('nim', $pengurus->nim ?? '') }}" class="form-input text-xs" placeholder="cth: 2315201030">
                </div>

                <div>
                    <label class="form-label">Semester</label>
                    <input type="number" name="semester" min="1" max="14" value="{{ old('semester', $pengurus->semester ?? '') }}" class="form-input text-xs" placeholder="cth: 3 / 5 / 7">
                </div>

                <div>
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="urutan" min="0" value="{{ old('urutan', $pengurus->urutan ?? 0) }}" class="form-input text-xs">
                </div>
            </div>

            <div>
                <label class="form-label">Foto Profil (Opsional, Maks 2MB)</label>
                @if($pengurus && $pengurus->foto)
                    <div class="flex items-center gap-3 mb-2">
                        <img src="{{ $pengurus->foto_url }}" alt="Foto saat ini" class="w-12 h-12 rounded-full object-cover border border-gray-200">
                        <span class="text-xs text-gray-500">Foto profil saat ini</span>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="aktif" name="aktif" value="1" {{ old('aktif', $pengurus->aktif ?? true) ? 'checked' : '' }} class="rounded text-navy focus:ring-navy">
                <label for="aktif" class="text-xs font-semibold text-gray-700">Pengurus Aktif</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.pengurus.index') }}" class="text-xs text-gray-500 hover:text-navy">Batal</a>
                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold">
                    {{ $pengurus ? 'Perbarui Pengurus' : 'Simpan Pengurus' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

