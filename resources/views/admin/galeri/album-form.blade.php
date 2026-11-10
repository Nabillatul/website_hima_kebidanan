@extends('layouts.admin')

@section('title', $album ? 'Edit Album' : 'Buat Album')
@section('page-title', $album ? 'Ubah Informasi Album' : 'Buat Album Galeri Baru')

@section('content')

<div class="max-w-2xl">
    <div class="admin-card">
        <form action="{{ $album ? route('admin.album.update', $album) : route('admin.album.store') }}"
              method="POST"
              class="space-y-5">
            @csrf
            @if($album)
                @method('PUT')
            @endif

            <div>
                <label class="form-label">Nama Album <span class="text-pink">*</span></label>
                <input type="text" name="nama_album" value="{{ old('nama_album', $album->nama_album ?? '') }}" required class="form-input text-xs" placeholder="cth: Pelantikan Kabinet Vibidan 2025">
            </div>

            <div>
                <label class="form-label">Tanggal Kegiatan</label>
                <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $album && $album->tanggal_kegiatan ? $album->tanggal_kegiatan->format('Y-m-d') : '') }}" class="form-input text-xs">
            </div>

            <div>
                <label class="form-label">Deskripsi Album</label>
                <textarea name="deskripsi" rows="3" class="form-input text-xs" placeholder="Keterangan singkat tentang dokumentasi kegiatan...">{{ old('deskripsi', $album->deskripsi ?? '') }}</textarea>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.album.index') }}" class="text-xs text-gray-500 hover:text-navy">Batal</a>
                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold">
                    {{ $album ? 'Perbarui Album' : 'Buat & Lanjut Upload Foto' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

