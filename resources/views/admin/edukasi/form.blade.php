@extends('layouts.admin')

@section('title', $artikel ? 'Edit Artikel' : 'Tulis Artikel')
@section('page-title', $artikel ? 'Ubah Artikel Edukasi' : 'Tulis Artikel Edukasi Kesehatan Baru')

@section('content')

<div class="max-w-3xl">
    <div class="admin-card">
        <form action="{{ $artikel ? route('admin.edukasi.update', $artikel) : route('admin.edukasi.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($artikel)
                @method('PUT')
            @endif

            <div>
                <label class="form-label">Judul Artikel Edukasi <span class="text-pink">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $artikel->judul ?? '') }}" required class="form-input text-xs" placeholder="cth: Mengenal Tanda Bahaya Kehamilan...">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Kategori Edukasi <span class="text-pink">*</span></label>
                    <select name="kategori" required class="form-input text-xs">
                        @foreach(['Kehamilan', 'Persalinan', 'Nifas', 'Bayi Baru Lahir', 'Kesehatan Reproduksi', 'Lainnya'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $artikel->kategori ?? '') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Nama Penulis / Tim</label>
                    <input type="text" name="penulis" value="{{ old('penulis', $artikel->penulis ?? 'Tim Edukasi HIMA Kebidanan UPTT') }}" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Status <span class="text-pink">*</span></label>
                    <select name="status" required class="form-input text-xs">
                        <option value="publish" {{ old('status', $artikel->status ?? 'publish') === 'publish' ? 'selected' : '' }}>Terbitkan Langsung</option>
                        <option value="draft" {{ old('status', $artikel->status ?? '') === 'draft' ? 'selected' : '' }}>Simpan Draft</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label">Isi Lengkap Artikel (Editor HTML didukung) <span class="text-pink">*</span></label>
                <textarea name="isi" rows="10" required class="form-input text-xs font-mono" placeholder="Tuliskan materi edukasi ilmiah kebidanan...">{{ old('isi', $artikel->isi ?? '') }}</textarea>
            </div>

            <div>
                <label class="form-label">Sumber & Referensi Medis</label>
                <textarea name="sumber_referensi" rows="3" class="form-input text-xs font-mono" placeholder="1. Kemenkes RI (2020)...&#10;2. WHO Guidelines...">{{ old('sumber_referensi', $artikel->sumber_referensi ?? '') }}</textarea>
                <p class="text-[11px] text-gray-400 mt-1">Tuliskan buku rujukan, jurnal kebidanan, atau pedoman Kemenkes/WHO.</p>
            </div>

            <div>
                <label class="form-label">Gambar Ilustrasi (Maks 2MB)</label>
                @if($artikel && $artikel->gambar)
                    <div class="mb-2">
                        <img src="{{ $artikel->gambar_url }}" alt="Gambar" class="w-24 h-16 object-cover rounded-xl border border-gray-200">
                    </div>
                @endif
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.edukasi.index') }}" class="text-xs text-gray-500 hover:text-navy">Batal</a>
                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold">
                    {{ $artikel ? 'Perbarui Artikel' : 'Simpan & Publikasikan' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

