<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $query = Album::withCount('fotos')->latest();

        if ($request->filled('cari')) {
            $query->where('nama_album', 'like', '%' . $request->cari . '%');
        }

        $album = $query->paginate(10)->withQueryString();

        return view('admin.galeri.index', compact('album'));
    }

    public function create()
    {
        return view('admin.galeri.album-form', ['album' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_album'       => 'required|string|max:200',
            'deskripsi'        => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['nama_album']) . '-' . time();

        $album = Album::create($validated);

        return redirect()->route('admin.album.show', $album)->with('success', 'Album berhasil dibuat. Silakan unggah foto kegiatan.');
    }

    public function show(Album $album)
    {
        $album->load(['fotos' => fn($q) => $q->orderBy('urutan')]);
        return view('admin.galeri.show', compact('album'));
    }

    public function edit(Album $album)
    {
        return view('admin.galeri.album-form', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'nama_album'       => 'required|string|max:200',
            'deskripsi'        => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
        ]);

        $album->update($validated);

        return redirect()->route('admin.album.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album)
    {
        foreach ($album->fotos as $foto) {
            if (Storage::disk('public')->exists($foto->path)) {
                Storage::disk('public')->delete($foto->path);
            }
        }
        $album->delete();

        return redirect()->route('admin.album.index')->with('success', 'Album berhasil dihapus.');
    }
}

