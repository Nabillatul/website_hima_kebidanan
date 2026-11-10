@extends('layouts.admin')

@section('title', $agenda ? 'Edit Agenda' : 'Tambah Agenda')
@section('page-title', $agenda ? 'Ubah Agenda Kegiatan' : 'Tambah Agenda Baru')

@section('content')

<div class="max-w-2xl">
    <div class="admin-card">
        <form action="{{ $agenda ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}"
              method="POST"
              class="space-y-5">
            @csrf
            @if($agenda)
                @method('PUT')
            @endif

            <div>
                <label class="form-label">Nama Kegiatan <span class="text-pink">*</span></label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $agenda->nama_kegiatan ?? '') }}" required class="form-input text-xs" placeholder="cth: Rapat Koordinasi Kabinet Vibidan">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Tanggal Pelaksanaan <span class="text-pink">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $agenda ? $agenda->tanggal->format('Y-m-d') : '') }}" required class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Waktu Mulai (WIB)</label>
                    <input type="text" name="waktu_mulai" value="{{ old('waktu_mulai', $agenda->waktu_mulai ?? '') }}" placeholder="cth: 09:00" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Waktu Selesai (WIB)</label>
                    <input type="text" name="waktu_selesai" value="{{ old('waktu_selesai', $agenda->waktu_selesai ?? '') }}" placeholder="cth: 12:00" class="form-input text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Lokasi Kegiatan</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $agenda->lokasi ?? '') }}" placeholder="cth: Aula Gedung Utama UPTT" class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label">Status <span class="text-pink">*</span></label>
                    <select name="status" required class="form-input text-xs">
                        <option value="akan_datang" {{ old('status', $agenda->status ?? 'akan_datang') === 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
                        <option value="berlangsung" {{ old('status', $agenda->status ?? '') === 'berlangsung' ? 'selected' : '' }}>Sedang Berlangsung</option>
                        <option value="selesai" {{ old('status', $agenda->status ?? '') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label">Keterangan / Rincian Kegiatan</label>
                <textarea name="keterangan" rows="3" class="form-input text-xs" placeholder="Deskripsi singkat kegiatan...">{{ old('keterangan', $agenda->keterangan ?? '') }}</textarea>
            </div>

            <div>
                <label class="form-label">Persyaratan / Catatan Peserta</label>
                <textarea name="persyaratan_peserta" rows="2" class="form-input text-xs" placeholder="cth: Membawa almamater dan alat tulis...">{{ old('persyaratan_peserta', $agenda->persyaratan_peserta ?? '') }}</textarea>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.agenda.index') }}" class="text-xs text-gray-500 hover:text-navy">Batal</a>
                <button type="submit" class="btn-navy text-xs px-5 py-2.5 rounded-xl font-semibold">
                    {{ $agenda ? 'Perbarui Agenda' : 'Simpan Agenda' }}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

