<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\ArtikelEdukasi;
use App\Models\Berita;
use App\Models\Album;
use App\Models\KritikSaran;
use App\Models\Pengurus;
use App\Models\ProgramKerja;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'berita'        => Berita::published()->count(),
            'agenda'        => Agenda::akanDatang()->count(),
            'album'         => Album::count(),
            'artikel'       => ArtikelEdukasi::published()->count(),
            'kritik_baru'   => KritikSaran::belumDibaca()->count(),
            'pengurus'      => Pengurus::aktif()->count(),
            'proker'        => ProgramKerja::published()->count(),
        ];

        $kritikTerbaru  = KritikSaran::latest()->take(5)->get();
        $agendaTerdekat = Agenda::akanDatang()->orderBy('tanggal')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'kritikTerbaru', 'agendaTerdekat'));
    }
}
