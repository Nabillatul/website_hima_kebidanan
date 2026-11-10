<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\ArtikelEdukasi;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function index(Request $request)
    {
        $query = ArtikelEdukasi::published()->latest('tanggal_terbit');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        $artikel = $query->paginate(9)->withQueryString();

        $kategoriList = ['Kehamilan', 'Persalinan', 'Nifas', 'Bayi Baru Lahir', 'Kesehatan Reproduksi', 'Lainnya'];

        return view('publik.edukasi.index', compact('artikel', 'kategoriList'));
    }

    public function show(string $slug)
    {
        $artikel = ArtikelEdukasi::published()->where('slug', $slug)->firstOrFail();

        $artikelTerkait = ArtikelEdukasi::published()
            ->where('kategori', $artikel->kategori)
            ->where('id', '!=', $artikel->id)
            ->latest('tanggal_terbit')
            ->take(3)
            ->get();

        return view('publik.edukasi.show', compact('artikel', 'artikelTerkait'));
    }
}

