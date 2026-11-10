@extends('layouts.admin')

@section('title', $berita ? 'Edit Berita' : 'Tulis Berita')
@section('page-title', $berita ? 'Ubah Berita / Pengumuman' : 'Tulis Berita Baru')

@section('content')

<div class="max-w-3xl">
    <div class="admin-card">
        <form action="{{ $berita ? route('admin.berita.update', $berita) : route('admin.berita.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($berita)
                @method('PUT')
            @endif

            <div>
                <label class="form-label">Judul Berita / Pengumuman <span class="text-pink">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $berita->judul ?? '') }}" required class="form-input text-xs" placeholder="cth: Pelantikan Pengurus HIMA Kebidanan...">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Kategori <span class="text-pink">*</span></label>
                    <select name="kategori" required class="form-input text-xs">
                        <option value="Berita" {{ old('kategori', $berita->kategori ?? '') === 'Berita' ? 'selected' : '' }}>Berita</option>
                        <option value="Pengumuman" {{ old('kategori', $berita->kategori ?? '') === 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Status Publikasi <span class="text-pink">*</span></label>
                    <select name="status" required class="form-input text-xs">
                        <option value="publish" {{ old('status', $berita->status ?? 'publish') === 'publish' ? 'selected' : '' }}>Terbitkan Langsung (Publish)</option>
                        <option value="draft" {{ old('status', $berita->status ?? '') === 'draft' ? 'selected' : '' }}>Simpan Draft</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Tanggal Terbit</label>
                    <input type="datetime-local" name="tanggal_terbit"
                           value="{{ old('tanggal_terbit', $berita && $berita->tanggal_terbit ? $berita->tanggal_terbit->format('Y-m-d\TH:i') : '') }}"
                           class="form-input text-xs">
                </div>
            </div>

            <div class="flex items-center gap-2 py-1">
                <input type="checkbox" id="sematkan_beranda" name="sematkan_beranda" value="1"
                       {{ old('sematkan_beranda', $berita->sematkan_beranda ?? false) ? 'checked' : '' }}
                       class="rounded text-pink focus:ring-pink">
                <label for="sematkan_beranda" class="text-xs font-semibold text-gray-700 cursor-pointer">
                    Sematkan di Beranda (Pinned Announcement)
                </label>
            </div>

            <div>
                <label class="form-label">Isi Lengkap Berita (Editor HTML didukung) <span class="text-pink">*</span></label>
                <textarea name="isi" rows="10" required class="form-input text-xs font-mono" placeholder="Tulis isi berita atau pengumuman lengkap...">{{ old('isi', $berita->isi ?? '') }}</textarea>
            </div>

            <div>
                <label class="form-label">Gambar Utama / Poster (Maks 2MB)</label>
                @if($berita && $berita->gambar)
                    <div class="mb-2">
                        <img src="{{ $berita->gambar_url }}" alt="Gambar" class="w-24 h-16 object-cover rounded-xl border border-gray-200">
                    </div>
                @endif
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.berita.index') }}" class="text-xs text-gray-500 hover:text-navy">Batal</a>
                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold">
                    {{ $berita ? 'Perbarui Berita' : 'Simpan & Publikasikan' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

