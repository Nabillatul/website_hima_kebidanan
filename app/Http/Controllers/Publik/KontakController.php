<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\KritikSaran;
use App\Models\ProfilHima;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $profil = ProfilHima::getInstance();
        return view('publik.kontak', compact('profil'));
    }

    public function kirim(Request $request)
    {
        // Honeypot anti-spam
        if ($request->filled('website_url')) {
            return redirect()->route('kontak.index')->with('success', 'Terima kasih atas pesan dan partisipasi Anda!');
        }

        $validated = $request->validate([
            'nama'     => 'nullable|string|max:100',
            'email'    => 'nullable|email|max:100',
            'kategori' => 'required|in:Kritik,Saran,Pertanyaan',
            'pesan'    => 'required|string|max:2000',
        ], [
            'kategori.required' => 'Silakan pilih kategori pesan.',
            'kategori.in'       => 'Kategori pesan tidak valid.',
            'pesan.required'    => 'Isi pesan tidak boleh kosong.',
            'pesan.max'         => 'Pesan maksimal 2000 karakter.',
        ]);

        KritikSaran::create([
            'nama'       => !empty(trim($validated['nama'] ?? '')) ? trim($validated['nama']) : 'Anonim',
            'email'      => $validated['email'] ?? null,
            'kategori'   => $validated['kategori'],
            'pesan'      => $validated['pesan'],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('kontak.index')->with('success', 'Terima kasih! Kritik, saran, atau pertanyaan Anda telah terkirim kepada pengurus HIMA.');
    }
}

