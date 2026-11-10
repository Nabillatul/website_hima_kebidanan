<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengurus::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('jabatan', 'like', "%{$cari}%")
                  ->orWhere('nim', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }

        $pengurus = $query->terurut()->paginate(15)->withQueryString();

        return view('admin.pengurus.index', compact('pengurus'));
    }

    public function create()
    {
        return view('admin.pengurus.form', ['pengurus' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        $validated['aktif'] = $request->has('aktif');

        Pengurus::create($validated);

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function edit(Pengurus $pengurus)
    {
        return view('admin.pengurus.form', ['pengurus' => $pengurus]);
    }

    public function update(Request $request, Pengurus $pengurus)
    {
        $validated = $this->validasi($request, $pengurus->id);

        if ($request->hasFile('foto')) {
            if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
                Storage::disk('public')->delete($pengurus->foto);
            }
            $validated['foto'] = $request->file('foto')->store('pengurus', 'public');
        }

        $validated['aktif'] = $request->has('aktif');

        $pengurus->update($validated);

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Pengurus $pengurus)
    {
        if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
            Storage::disk('public')->delete($pengurus->foto);
        }
        $pengurus->delete();

        return back()->with('success', 'Data pengurus berhasil dihapus.');
    }

    private function validasi(Request $request, $id = null): array
    {
        return $request->validate([
            'nama'     => 'required|string|max:100',
            'nim'      => 'nullable|string|max:30',
            'jabatan'  => 'required|string|max:100',
            'bidang'   => 'required|in:Pengurus Inti,Kominfo,SosMas,MinBa',
            'semester' => 'nullable|integer|min:1|max:14',
            'urutan'   => 'nullable|integer|min:0',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
    }
}

