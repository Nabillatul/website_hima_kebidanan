<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KritikSaran;
use Illuminate\Http\Request;

class KritikSaranController extends Controller
{
    public function index(Request $request)
    {
        $query = KritikSaran::latest();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            if ($request->status === 'sudah') {
                $query->where('sudah_dibaca', true);
            } elseif ($request->status === 'belum') {
                $query->where('sudah_dibaca', false);
            }
        }

        $kritikSaran = $query->paginate(15)->withQueryString();

        return view('admin.kritik-saran.index', compact('kritikSaran'));
    }

    public function tandaiBaca($id)
    {
        $pesan = KritikSaran::findOrFail($id);
        $pesan->update(['sudah_dibaca' => !$pesan->sudah_dibaca]);

        $status = $pesan->sudah_dibaca ? 'sudah dibaca' : 'belum dibaca';
        return back()->with('success', "Pesan ditandai sebagai {$status}.");
    }

    public function destroy($id)
    {
        KritikSaran::findOrFail($id)->delete();
        return back()->with('success', 'Pesan kritik & saran berhasil dihapus.');
    }
}

