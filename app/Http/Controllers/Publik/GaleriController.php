<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Album;

class GaleriController extends Controller
{
    public function index()
    {
        $album = Album::withCount('fotos')
            ->latest('tanggal_kegiatan')
            ->paginate(12);

        return view('publik.galeri.index', compact('album'));
    }

    public function show(string $slug)
    {
        $album = Album::where('slug', $slug)->firstOrFail();
        $album->load(['fotos' => fn($q) => $q->orderBy('urutan')]);

        $albumLain = Album::where('id', '!=', $album->id)
            ->withCount('fotos')
            ->latest()
            ->take(4)
            ->get();

        return view('publik.galeri.show', compact('album', 'albumLain'));
    }
}

