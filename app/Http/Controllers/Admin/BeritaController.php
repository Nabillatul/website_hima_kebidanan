<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('user')->latest();

        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $berita = $query->paginate(10)->withQueryString();

        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.form', ['berita' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $validated['slug'] = $this->generateSlug($request->judul);
        $validated['user_id'] = auth()->id();
        $validated['sematkan_beranda'] = $request->has('sematkan_beranda');
        $validated['tanggal_terbit'] = $request->status === 'publish' ? ($request->filled('tanggal_terbit') ? $request->tanggal_terbit : now()) : null;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita/Pengumuman berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.form', ['berita' => $berita]);
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $this->validasi($request);
        $validated['slug'] = $this->generateSlug($request->judul, $berita->id);
        $validated['sematkan_beranda'] = $request->has('sematkan_beranda');

        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        if ($request->status === 'publish') {
            $validated['tanggal_terbit'] = $request->filled('tanggal_terbit') ? $request->tanggal_terbit : ($berita->tanggal_terbit ?? now());
        }

        $berita->update($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita/Pengumuman berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        return back()->with('success', 'Berita/Pengumuman berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'            => 'required|string|max:300',
            'kategori'         => 'required|in:Berita,Pengumuman',
            'gambar'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'isi'              => 'required|string',
            'status'           => 'required|in:draft,publish',
            'tanggal_terbit'   => 'nullable|date',
        ]);
    }

    private function generateSlug(string $judul, $exceptId = null): string
    {
        $slug = Str::slug($judul);
        $query = Berita::where('slug', $slug);
        if ($exceptId) $query->where('id', '!=', $exceptId);
        if ($query->exists()) $slug .= '-' . time();
        return $slug;
    }
}

