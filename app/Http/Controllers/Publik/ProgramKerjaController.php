<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerja;

class ProgramKerjaController extends Controller
{
    public function index()
    {
        $proker = ProgramKerja::published()
            ->orderBy('urutan')
            ->paginate(9);

        return view('publik.program-kerja.index', compact('proker'));
    }

    public function show(string $slug)
    {
        $proker = ProgramKerja::published()->where('slug', $slug)->firstOrFail();

        $prokerLainnya = ProgramKerja::published()
            ->where('id', '!=', $proker->id)
            ->orderBy('urutan')
            ->take(4)
            ->get();

        return view('publik.program-kerja.show', compact('proker', 'prokerLainnya'));
    }
}

