<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Agenda::latest('tanggal');

        if ($request->filled('cari')) {
            $query->where('nama_kegiatan', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('status')) {
            if ($request->status === 'akan_datang') {
                $query->where('tanggal', '>=', Carbon::today());
            } elseif ($request->status === 'selesai') {
                $query->where('tanggal', '<', Carbon::today());
            }
        }

        $agenda = $query->paginate(10)->withQueryString();

        return view('admin.agenda.index', compact('agenda'));
    }

    public function create()
    {
        return view('admin.agenda.form', ['agenda' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        Agenda::create($validated);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.form', ['agenda' => $agenda]);
    }

    public function update(Request $request, Agenda $agenda)
    {
        $validated = $this->validasi($request);
        $agenda->update($validated);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return back()->with('success', 'Agenda berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan'       => 'required|string|max:200',
            'tanggal'             => 'required|date',
            'waktu_mulai'         => 'nullable|string|max:10',
            'waktu_selesai'       => 'nullable|string|max:10',
            'lokasi'              => 'nullable|string|max:200',
            'keterangan'          => 'nullable|string',
            'persyaratan_peserta' => 'nullable|string',
            'status'              => 'required|in:akan_datang,berlangsung,selesai',
        ]);
    }
}

