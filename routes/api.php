<?php

use Illuminate\Support\Facades\Route;

// API untuk kalender agenda (JSON)
Route::get('/agenda/bulan', function (\Illuminate\Http\Request $request) {
    $bulan = $request->get('bulan', now()->month);
    $tahun = $request->get('tahun', now()->year);

    $agenda = \App\Models\Agenda::whereYear('tanggal', $tahun)
        ->whereMonth('tanggal', $bulan)
        ->get(['id', 'nama_kegiatan', 'tanggal', 'waktu_mulai', 'lokasi', 'status']);

    return response()->json($agenda);
});
