<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramKerjaController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramKerja::query();

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        $proker = $query->orderBy('urutan')->paginate(10)->withQueryString();

        return view('admin.program-kerja.index', compact('proker'));
    }

    public function create()
    {
        return view('admin.program-kerja.form', ['proker' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $validated['slug'] = $this->generateSlug($request->judul);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('program-kerja', 'public');
        }

        ProgramKerja::create($validated);

        return redirect()->route('admin.program-kerja.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(ProgramKerja $programKerja)
    {
        return view('admin.program-kerja.form', ['proker' => $programKerja]);
    }

    public function update(Request $request, ProgramKerja $programKerja)
    {
        $validated = $this->validasi($request);
        $validated['slug'] = $this->generateSlug($request->judul, $programKerja->id);

        if ($request->hasFile('gambar')) {
            if ($programKerja->gambar && Storage::disk('public')->exists($programKerja->gambar)) {
                Storage::disk('public')->delete($programKerja->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('program-kerja', 'public');
        }

        $programKerja->update($validated);

        return redirect()->route('admin.program-kerja.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(ProgramKerja $programKerja)
    {
        if ($programKerja->gambar && Storage::disk('public')->exists($programKerja->gambar)) {
            Storage::disk('public')->delete($programKerja->gambar);
        }
        $programKerja->delete();

        return back()->with('success', 'Program kerja berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'     => 'required|string|max:200',
            'ringkasan' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'    => 'required|in:draft,publish',
            'bidang'    => 'nullable|string|max:100',
            'urutan'    => 'nullable|integer|min:0',
        ]);
    }

    private function generateSlug(string $judul, $exceptId = null): string
    {
        $slug = Str::slug($judul);
        $query = ProgramKerja::where('slug', $slug);
        if ($exceptId) $query->where('id', '!=', $exceptId);
        if ($query->exists()) {
            $slug .= '-' . time();
        }
        return $slug;
    }
}

