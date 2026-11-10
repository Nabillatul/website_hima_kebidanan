<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    public function store(Request $request, Album $album)
    {
        $request->validate([
            'fotos'   => 'required|array|min:1',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $uploadedCount = 0;

        foreach ($request->file('fotos') as $file) {
            $path = $file->store('galeri/' . $album->id, 'public');

            $isFirst = $album->fotos()->count() === 0 && $uploadedCount === 0;

            Foto::create([
                'album_id'  => $album->id,
                'path'      => $path,
                'caption'   => $request->caption,
                'is_sampul' => $isFirst,
                'urutan'    => $album->fotos()->count() + $uploadedCount,
            ]);

            if ($isFirst) {
                $album->update(['foto_sampul' => $path]);
            }

            $uploadedCount++;
        }

        return back()->with('success', "{$uploadedCount} foto berhasil diunggah.");
    }

    public function destroy(Foto $foto)
    {
        if (Storage::disk('public')->exists($foto->path)) {
            Storage::disk('public')->delete($foto->path);
        }

        $album = $foto->album;
        $wasSampul = $foto->is_sampul;
        $foto->delete();

        if ($wasSampul && $album) {
            $nextFoto = $album->fotos()->first();
            if ($nextFoto) {
                $nextFoto->update(['is_sampul' => true]);
                $album->update(['foto_sampul' => $nextFoto->path]);
            } else {
                $album->update(['foto_sampul' => null]);
            }
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function setSampul(Foto $foto)
    {
        Foto::where('album_id', $foto->album_id)->update(['is_sampul' => false]);
        $foto->update(['is_sampul' => true]);
        $foto->album->update(['foto_sampul' => $foto->path]);

        return back()->with('success', 'Foto berhasil ditetapkan sebagai sampul album.');
    }
}

