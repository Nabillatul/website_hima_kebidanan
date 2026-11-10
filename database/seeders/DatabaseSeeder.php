<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $this->call([
            UserSeeder::class,
            ProfilHimaSeeder::class,
            // Seeder dummy di bawah dinonaktifkan agar konten diisi manual oleh admin:
            // PengurusSeeder::class,
            // ProgramKerjaSeeder::class,
            // BeritaSeeder::class,
            // AgendaSeeder::class,
            // GaleriSeeder::class,
            // ArtikelEdukasiSeeder::class,
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
