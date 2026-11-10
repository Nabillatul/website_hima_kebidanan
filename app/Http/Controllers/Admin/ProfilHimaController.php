<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilHima;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilHimaController extends Controller
{
    public function edit()
    {
        $profil = ProfilHima::getInstance();
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_organisasi'    => 'required|string|max:150',
            'nama_kabinet'       => 'required|string|max:100',
            'tagline'            => 'required|string|max:200',
            'logo'               => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'logo_kabinet'       => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'foto_struktur'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'profil'             => 'nullable|string',
            'visi'               => 'nullable|string',
            'tujuan'             => 'nullable|string',
            'misi'               => 'nullable|array',
            'misi.*'             => 'nullable|string|max:500',
            'email'              => 'nullable|email|max:100',
            'instagram'          => 'nullable|url|max:200',
            'whatsapp'           => 'nullable|string|max:25',
            'alamat_sekretariat' => 'nullable|string|max:500',
        ]);

        if (isset($validated['misi'])) {
            $validated['misi'] = array_values(array_filter($validated['misi']));
        }

        $profil = ProfilHima::getInstance();

        if ($request->hasFile('logo')) {
            if ($profil->logo && Storage::disk('public')->exists($profil->logo)) {
                Storage::disk('public')->delete($profil->logo);
            }
            $validated['logo'] = $request->file('logo')->store('profil', 'public');
        }

        if ($request->hasFile('logo_kabinet')) {
            if ($profil->logo_kabinet && Storage::disk('public')->exists($profil->logo_kabinet)) {
                Storage::disk('public')->delete($profil->logo_kabinet);
            }
            $validated['logo_kabinet'] = $request->file('logo_kabinet')->store('profil', 'public');
        }

        if ($request->hasFile('foto_struktur')) {
            if ($profil->foto_struktur && Storage::disk('public')->exists($profil->foto_struktur)) {
                Storage::disk('public')->delete($profil->foto_struktur);
            }
            $validated['foto_struktur'] = $request->file('foto_struktur')->store('profil', 'public');
        }

        $profil->update($validated);

        return back()->with('success', 'Profil HIMA berhasil diperbarui.');
    }
}

