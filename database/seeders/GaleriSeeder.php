<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Foto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Foto::truncate();
        Album::truncate();
        Schema::enableForeignKeyConstraints();

        // Buat album contoh
        Album::create([
            'nama_album'       => '[CONTOH] Pelantikan Kabinet Vibidan 2025',
            'slug'             => 'pelantikan-kabinet-vibidan-2025',
            'deskripsi'        => 'Dokumentasi kegiatan pelantikan pengurus HIMA Kebidanan Kabinet Vibidan periode 2025/2026.',
            'tanggal_kegiatan' => now()->subDays(30)->format('Y-m-d'),
        ]);
    }
}
