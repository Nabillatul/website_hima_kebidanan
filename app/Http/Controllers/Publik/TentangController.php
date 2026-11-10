<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use App\Models\ProfilHima;

class TentangController extends Controller
{
    public function index()
    {
        $profil = ProfilHima::getInstance();

        $pengurusPerBidang = Pengurus::aktif()
            ->terurut()
            ->get()
            ->groupBy('bidang');

        return view('publik.tentang', compact('profil', 'pengurusPerBidang'));
    }
}

