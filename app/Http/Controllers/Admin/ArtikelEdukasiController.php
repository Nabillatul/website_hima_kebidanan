<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtikelEdukasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArtikelEdukasiController extends Controller
{
    public function index(Request $request)
    {
        $query = ArtikelEdukasi::with('user')->latest();

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $artikel = $query->paginate(10)->withQueryString();

        return view('admin.edukasi.index', compact('artikel'));
    }

    public function create()
    {
        return view('admin.edukasi.form', ['artikel' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $validated['slug'] = $this->generateSlug($request->judul);
        $validated['user_id'] = auth()->id();
        $validated['tanggal_terbit'] = $request->status === 'publish' ? ($request->filled('tanggal_terbit') ? $request->tanggal_terbit : now()) : null;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('edukasi', 'public');
        }

        ArtikelEdukasi::create($validated);

        return redirect()->route('admin.edukasi.index')->with('success', 'Artikel edukasi berhasil ditambahkan.');
    }

    public function edit(ArtikelEdukasi $edukasi)
    {
        return view('admin.edukasi.form', ['artikel' => $edukasi]);
    }

    public function update(Request $request, ArtikelEdukasi $edukasi)
    {
        $validated = $this->validasi($request);
        $validated['slug'] = $this->generateSlug($request->judul, $edukasi->id);

        if ($request->hasFile('gambar')) {
            if ($edukasi->gambar && Storage::disk('public')->exists($edukasi->gambar)) {
                Storage::disk('public')->delete($edukasi->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('edukasi', 'public');
        }

        if ($request->status === 'publish') {
            $validated['tanggal_terbit'] = $request->filled('tanggal_terbit') ? $request->tanggal_terbit : ($edukasi->tanggal_terbit ?? now());
        }

        $edukasi->update($validated);

        return redirect()->route('admin.edukasi.index')->with('success', 'Artikel edukasi berhasil diperbarui.');
    }

    public function destroy(ArtikelEdukasi $edukasi)
    {
        if ($edukasi->gambar && Storage::disk('public')->exists($edukasi->gambar)) {
            Storage::disk('public')->delete($edukasi->gambar);
        }
        $edukasi->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'            => 'required|string|max:300',
            'kategori'         => 'required|in:Kehamilan,Persalinan,Nifas,Bayi Baru Lahir,Kesehatan Reproduksi,Lainnya',
            'gambar'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'isi'              => 'required|string',
            'sumber_referensi' => 'nullable|string',
            'penulis'          => 'nullable|string|max:100',
            'status'           => 'required|in:draft,publish',
            'tanggal_terbit'   => 'nullable|date',
        ]);
    }

    private function generateSlug(string $judul, $exceptId = null): string
    {
        $slug = Str::slug($judul);
        $query = ArtikelEdukasi::where('slug', $slug);
        if ($exceptId) $query->where('id', '!=', $exceptId);
        if ($query->exists()) $slug .= '-' . time();
        return $slug;
    }
}

