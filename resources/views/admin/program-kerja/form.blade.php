@extends('layouts.admin')

@section('title', $proker ? 'Edit Program Kerja' : 'Tambah Program Kerja')
@section('page-title', $proker ? 'Ubah Program Kerja' : 'Buat Program Kerja Baru')

@section('content')

<div class="max-w-3xl">
    <div class="admin-card">
        <form action="{{ $proker ? route('admin.program-kerja.update', $proker) : route('admin.program-kerja.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($proker)
                @method('PUT')
            @endif

            <div>
                <label class="form-label">Judul Program Kerja <span class="text-pink">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $proker->judul ?? '') }}" required class="form-input text-xs" placeholder="cth: Pembagian Masker Akibat Karhutla">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Bidang Pelaksana</label>
                    <select name="bidang" class="form-input text-xs">
                        <option value="">Pilih Bidang</option>
                        @foreach(['Pengurus Inti', 'Kominfo', 'SosMas', 'MinBa'] as $b)
                            <option value="{{ $b }}" {{ old('bidang', $proker->bidang ?? '') === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Status Publikasi <span class="text-pink">*</span></label>
                    <select name="status" required class="form-input text-xs">
                        <option value="publish" {{ old('status', $proker->status ?? 'publish') === 'publish' ? 'selected' : '' }}>Langsung Terbit (Publish)</option>
                        <option value="draft" {{ old('status', $proker->status ?? '') === 'draft' ? 'selected' : '' }}>Simpan Draft</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="urutan" min="0" value="{{ old('urutan', $proker->urutan ?? 0) }}" class="form-input text-xs">
                </div>
            </div>

            <div>
                <label class="form-label">Ringkasan Singkat</label>
                <textarea name="ringkasan" rows="2" class="form-input text-xs" placeholder="Ringkasan 1-2 kalimat untuk kartu depan...">{{ old('ringkasan', $proker->ringkasan ?? '') }}</textarea>
            </div>

            <div>
                <label class="form-label">Deskripsi Lengkap (HTML didukung)</label>
                <textarea name="deskripsi" rows="8" class="form-input text-xs font-mono" placeholder="Tuliskan latar belakang, tujuan, dan rincian kegiatan...">{{ old('deskripsi', $proker->deskripsi ?? '') }}</textarea>
            </div>

            <div>
                <label class="form-label">Gambar Dokumentasi / Sampul (Maks 2MB)</label>
                @if($proker && $proker->gambar)
                    <div class="mb-2">
                        <img src="{{ $proker->gambar_url }}" alt="Gambar" class="w-24 h-16 object-cover rounded-xl border border-gray-200">
                    </div>
                @endif
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.program-kerja.index') }}" class="text-xs text-gray-500 hover:text-navy">Batal</a>
                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold">
                    {{ $proker ? 'Perbarui Proker' : 'Simpan Proker' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

