@extends('layouts.admin')

@section('title', 'Kelola Profil HIMA')
@section('page-title', 'Pengaturan Profil Organisasi & Identitas')

@section('content')

<div class="max-w-4xl">
    <div class="admin-card">
        <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama Organisasi <span class="text-pink">*</span></label>
                    <input type="text" name="nama_organisasi" value="{{ old('nama_organisasi', $profil->nama_organisasi) }}" required class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Nama Kabinet <span class="text-pink">*</span></label>
                    <input type="text" name="nama_kabinet" value="{{ old('nama_kabinet', $profil->nama_kabinet) }}" required class="form-input text-xs">
                </div>
            </div>

            <div>
                <label class="form-label">Tagline Kabinet <span class="text-pink">*</span></label>
                <input type="text" name="tagline" value="{{ old('tagline', $profil->tagline) }}" required class="form-input text-xs">
            </div>

            <!-- Upload Logo & Foto -->
            <div class="p-4 rounded-2xl bg-cream/40 border border-cream-300 space-y-4">
                <h4 class="font-bold text-xs uppercase tracking-wider text-navy flex items-center gap-2">
                    <i data-lucide="image" class="w-4 h-4 text-pink"></i>
                    <span>Logo & Foto Resmi Organisasi</span>
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Logo HIMA (PNG / SVG / JPG, Maks 2MB)</label>
                        @if($profil->logo_url)
                            <div class="flex items-center gap-3 mb-2">
                                <img src="{{ $profil->logo_url }}" alt="Logo HIMA" class="h-12 w-12 object-contain bg-white rounded-xl p-1 border border-gray-200">
                                <span class="text-xs text-gray-500">Logo HIMA aktif</span>
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
                    </div>

                    <div>
                        <label class="form-label">Logo Kabinet (PNG / SVG / JPG, Maks 2MB)</label>
                        @if($profil->logo_kabinet_url)
                            <div class="flex items-center gap-3 mb-2">
                                <img src="{{ $profil->logo_kabinet_url }}" alt="Logo Kabinet" class="h-12 w-12 object-contain bg-white rounded-xl p-1 border border-gray-200">
                                <span class="text-xs text-gray-500">Logo Kabinet aktif</span>
                            </div>
                        @endif
                        <input type="file" name="logo_kabinet" accept="image/*" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
                    </div>
                </div>

                <div>
                    <label class="form-label">Foto Struktur Organisasi / Foto Bersama Kabinet (Opsional, Maks 4MB)</label>
                    @if($profil->foto_struktur_url)
                        <div class="mb-2">
                            <img src="{{ $profil->foto_struktur_url }}" alt="Foto Struktur" class="max-h-32 rounded-xl object-cover border border-gray-200">
                        </div>
                    @endif
                    <input type="file" name="foto_struktur" accept="image/*" class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
                </div>
            </div>

            <div>
                <label class="form-label">Profil Singkat HIMA</label>
                <textarea name="profil" rows="4" class="form-input text-xs">{{ old('profil', $profil->profil) }}</textarea>
            </div>

            <div>
                <label class="form-label">Visi Organisasi</label>
                <textarea name="visi" rows="3" class="form-input text-xs">{{ old('visi', $profil->visi) }}</textarea>
            </div>

            <!-- Misi 6 Item -->
            <div>
                <label class="form-label mb-2">Misi Organisasi (Poin Aksi)</label>
                <div class="space-y-2">
                    @php
                        $misiData = old('misi', $profil->misi ?? []);
                    @endphp
                    @for($i = 0; $i < 6; $i++)
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-navy text-white text-[11px] font-bold flex items-center justify-center flex-shrink-0">{{ $i + 1 }}</span>
                            <input type="text" name="misi[]" value="{{ $misiData[$i] ?? '' }}" placeholder="Poin misi ke-{{ $i + 1 }}" class="form-input text-xs">
                        </div>
                    @endfor
                </div>
            </div>

            <div>
                <label class="form-label">Tujuan Organisasi</label>
                <textarea name="tujuan" rows="4" class="form-input text-xs">{{ old('tujuan', $profil->tujuan) }}</textarea>
            </div>

            <div class="border-t border-gray-100 pt-5">
                <h4 class="font-bold text-xs uppercase tracking-wider text-navy mb-4">Saluran Kontak Resmi</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Email Resmi</label>
                        <input type="email" name="email" value="{{ old('email', $profil->email) }}" class="form-input text-xs">
                    </div>

                    <div>
                        <label class="form-label">URL Instagram</label>
                        <input type="url" name="instagram" value="{{ old('instagram', $profil->instagram) }}" class="form-input text-xs">
                    </div>

                    <div>
                        <label class="form-label">Nomor WhatsApp (cth: 6281234567890)</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $profil->whatsapp) }}" class="form-input text-xs">
                    </div>
                </div>
            </div>

            <div>
                <label class="form-label">Alamat Sekretariat</label>
                <textarea name="alamat_sekretariat" rows="2" class="form-input text-xs">{{ old('alamat_sekretariat', $profil->alamat_sekretariat) }}</textarea>
            </div>

            <div class="pt-4 border-t border-gray-100">
                <button type="submit" class="btn-navy text-xs px-6 py-2.5 rounded-xl font-semibold shadow-md">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

