<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Agenda::orderBy('tanggal', 'desc');

        if ($request->filled('status')) {
            if ($request->status === 'akan_datang') {
                $query->where('tanggal', '>=', Carbon::today());
            } elseif ($request->status === 'selesai') {
                $query->where('tanggal', '<', Carbon::today());
            }
        }

        $agenda = $query->paginate(10)->withQueryString();

        return view('publik.agenda.index', compact('agenda'));
    }

    public function kalender()
    {
        $bulan = request('bulan', now()->month);
        $tahun = request('tahun', now()->year);

        $agendaBulanIni = Agenda::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal')
            ->get();

        return view('publik.agenda.kalender', compact('agendaBulanIni', 'bulan', 'tahun'));
    }
}

