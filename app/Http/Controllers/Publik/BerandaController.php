<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Album;
use App\Models\ArtikelEdukasi;
use App\Models\Berita;
use App\Models\Pengurus;
use App\Models\ProfilHima;
use App\Models\ProgramKerja;

class BerandaController extends Controller
{
    public function index()
    {
        $profil = ProfilHima::getInstance();

        $beritaTerbaru = Berita::published()
            ->latest('tanggal_terbit')
            ->take(3)
            ->get();

        $pengumumanPenting = Berita::published()
            ->where('sematkan_beranda', true)
            ->latest('tanggal_terbit')
            ->take(3)
            ->get();

        $agendaTerdekat = Agenda::akanDatang()
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        $albumGaleri = Album::withCount('fotos')
            ->latest()
            ->take(8)
            ->get();

        $artikelTerbaru = ArtikelEdukasi::published()
            ->latest('tanggal_terbit')
            ->take(3)
            ->get();

        $stats = [
            'pengurus' => Pengurus::aktif()->count(),
            'proker'   => ProgramKerja::published()->count(),
            'agenda'   => Agenda::count(),
            'artikel'  => ArtikelEdukasi::published()->count(),
        ];

        return view('publik.beranda', compact(
            'profil', 'beritaTerbaru', 'pengumumanPenting',
            'agendaTerdekat', 'albumGaleri', 'artikelTerbaru', 'stats'
        ));
    }
}

