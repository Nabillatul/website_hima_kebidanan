@extends('layouts.admin')

@section('title', 'Kelola Foto: ' . $album->nama_album)
@section('page-title', 'Kelola Foto Album: ' . $album->nama_album)

@section('content')

<div class="space-y-8 max-w-6xl">

    <!-- Upload Box -->
    <div class="admin-card bg-cream/40 border border-cream-300">
        <div class="flex items-center gap-2 mb-4 pb-2 border-b border-cream-300">
            <i data-lucide="upload-cloud" class="w-5 h-5 text-pink"></i>
            <h3 class="font-bold text-navy text-sm">Unggah Foto Baru ke Album Ini</h3>
        </div>

        <form action="{{ route('admin.foto.store', $album) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Pilih Foto Sekaligus (Bisa pilih banyak, maks 2MB per foto) <span class="text-pink">*</span></label>
                    <input type="file" name="fotos[]" multiple required accept="image/jpeg,image/png,image/webp"
                           class="form-input text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-navy file:text-white">
                </div>

                <div>
                    <label class="form-label">Keterangan / Caption Foto (Opsional)</label>
                    <input type="text" name="caption" placeholder="Keterangan singkat bersama..." class="form-input text-xs">
                </div>
            </div>

            <button type="submit" class="btn-pink text-xs px-5 py-2.5 rounded-xl font-semibold shadow-sm inline-flex items-center gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Unggah Foto Sekarang</span>
            </button>
        </form>
    </div>

    <!-- Foto Grid -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-navy text-sm uppercase tracking-wider">
                Foto Dalam Album ({{ $album->fotos->count() }})
            </h3>
            <a href="{{ route('admin.album.index') }}" class="text-xs font-semibold text-gray-500 hover:text-navy inline-flex items-center gap-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Daftar Album</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($album->fotos as $foto)
                <div class="admin-card p-2 relative group overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 relative mb-2">
                            <img src="{{ $foto->url }}" alt="{{ $foto->caption }}" class="w-full h-full object-cover">
                            @if($foto->is_sampul)
                                <span class="absolute top-2 left-2 bg-pink text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow-sm">
                                    Sampul
                                </span>
                            @endif
                        </div>

                        <p class="text-[11px] text-gray-600 truncate px-1 mb-2">
                            {{ $foto->caption ?? 'Tanpa keterangan' }}
                        </p>
                    </div>

                    <div class="pt-2 border-t border-gray-100 flex items-center justify-between px-1">
                        @if(!$foto->is_sampul)
                            <form action="{{ route('admin.foto.sampul', $foto) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-[10px] font-semibold text-navy hover:text-pink">
                                    Jadikan Sampul
                                </button>
                            </form>
                        @else
                            <span class="text-[10px] font-bold text-pink">Foto Sampul</span>
                        @endif

                        <form action="{{ route('admin.foto.destroy', $foto) }}" method="POST" onsubmit="return confirm('Hapus foto ini dari album?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:text-rose-800 p-1" title="Hapus Foto">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-gray-400 bg-white rounded-2xl border border-dashed border-gray-200">
                    <i data-lucide="image" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                    <p class="text-xs">Album ini belum memiliki foto. Gunakan form di atas untuk mengunggah.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection

