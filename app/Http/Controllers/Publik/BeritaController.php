<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::published()->latest('tanggal_terbit');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        $berita = $query->paginate(9)->withQueryString();

        $arsip = Berita::published()
            ->selectRaw('YEAR(tanggal_terbit) as tahun, MONTH(tanggal_terbit) as bulan, COUNT(*) as total')
            ->whereNotNull('tanggal_terbit')
            ->groupByRaw('YEAR(tanggal_terbit), MONTH(tanggal_terbit)')
            ->orderByRaw('YEAR(tanggal_terbit) DESC, MONTH(tanggal_terbit) DESC')
            ->take(12)
            ->get();

        return view('publik.berita.index', compact('berita', 'arsip'));
    }

    public function show(string $slug)
    {
        $berita = Berita::published()->where('slug', $slug)->firstOrFail();

        $beritaTerkait = Berita::published()
            ->where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->latest('tanggal_terbit')
            ->take(3)
            ->get();

        $whatsappUrl = 'https://api.whatsapp.com/send?text=' . urlencode(
            $berita->judul . ' - ' . route('berita.show', $berita->slug)
        );

        return view('publik.berita.show', compact('berita', 'beritaTerkait', 'whatsappUrl'));
    }
}

