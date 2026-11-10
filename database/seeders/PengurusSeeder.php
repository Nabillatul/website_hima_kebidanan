<?php

namespace Database\Seeders;

use App\Models\Pengurus;
use Illuminate\Database\Seeder;

class PengurusSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama
        Pengurus::truncate();

        $pengurusList = [
            // ===== PENGURUS INTI =====
            [
                'nama'    => 'Salsa Avrilia Sabri',
                'nim'     => '2315201030',
                'jabatan' => 'Ketua',
                'bidang'  => 'Pengurus Inti',
                'semester' => 7,
                'urutan'  => 1,
            ],
            [
                'nama'    => 'Jeny Sri Ulyna',
                'nim'     => '2415201016',
                'jabatan' => 'Wakil Ketua',
                'bidang'  => 'Pengurus Inti',
                'semester' => 5,
                'urutan'  => 2,
            ],
            [
                'nama'    => 'Shauma Dinia Saputri',
                'nim'     => '2415201023',
                'jabatan' => 'Sekretaris',
                'bidang'  => 'Pengurus Inti',
                'semester' => 5,
                'urutan'  => 3,
            ],
            [
                'nama'    => 'Nur Fadilah',
                'nim'     => '2515201006',
                'jabatan' => 'Bendahara',
                'bidang'  => 'Pengurus Inti',
                'semester' => 3,
                'urutan'  => 4,
            ],

            // ===== KOMINFO =====
            [
                'nama'    => 'Putri Marlisa',
                'nim'     => '2515201022',
                'jabatan' => 'Koordinator Kominfo',
                'bidang'  => 'Kominfo',
                'semester' => 3,
                'urutan'  => 5,
            ],
            [
                'nama'    => 'Nayla Amani',
                'nim'     => '2515201027',
                'jabatan' => 'Anggota Kominfo',
                'bidang'  => 'Kominfo',
                'semester' => 3,
                'urutan'  => 6,
            ],
            [
                'nama'    => 'Annisa Manda Syafitri',
                'nim'     => '2515201021',
                'jabatan' => 'Anggota Kominfo',
                'bidang'  => 'Kominfo',
                'semester' => 3,
                'urutan'  => 7,
            ],
            [
                'nama'    => 'Mutiara Zullianti',
                'nim'     => '2515201020',
                'jabatan' => 'Anggota Kominfo',
                'bidang'  => 'Kominfo',
                'semester' => 3,
                'urutan'  => 8,
            ],
            [
                'nama'    => 'Nilda Rasya Aqilla',
                'nim'     => '2515201018',
                'jabatan' => 'Anggota Kominfo',
                'bidang'  => 'Kominfo',
                'semester' => 3,
                'urutan'  => 9,
            ],

            // ===== SOSMAS =====
            [
                'nama'    => 'Anggun Fatril Ramadan',
                'nim'     => '2515201010',
                'jabatan' => 'Koordinator SosMas',
                'bidang'  => 'SosMas',
                'semester' => 3,
                'urutan'  => 10,
            ],
            [
                'nama'    => 'Mutia Tatat Sari',
                'nim'     => '2515201033',
                'jabatan' => 'Anggota SosMas',
                'bidang'  => 'SosMas',
                'semester' => 3,
                'urutan'  => 11,
            ],
            [
                'nama'    => 'Surya Nirwanda',
                'nim'     => '2515201032',
                'jabatan' => 'Anggota SosMas',
                'bidang'  => 'SosMas',
                'semester' => 3,
                'urutan'  => 12,
            ],
            [
                'nama'    => 'Agni Raditya',
                'nim'     => '2515201001',
                'jabatan' => 'Anggota SosMas',
                'bidang'  => 'SosMas',
                'semester' => 3,
                'urutan'  => 13,
            ],

            // ===== MINBA =====
            [
                'nama'    => 'Cha Cha Ayu Hapsari',
                'nim'     => '2515201009',
                'jabatan' => 'Koordinator MinBa',
                'bidang'  => 'MinBa',
                'semester' => 3,
                'urutan'  => 14,
            ],
            [
                'nama'    => 'Misra',
                'nim'     => null, // NIM menunggu konfirmasi
                'jabatan' => 'Anggota MinBa',
                'bidang'  => 'MinBa',
                'semester' => 3,
                'urutan'  => 15,
            ],
            [
                'nama'    => 'Bulan Febri Lestari',
                'nim'     => '2515201028',
                'jabatan' => 'Anggota MinBa',
                'bidang'  => 'MinBa',
                'semester' => 3,
                'urutan'  => 16,
            ],
            [
                'nama'    => 'Rani Anjani',
                'nim'     => '2515201029',
                'jabatan' => 'Anggota MinBa',
                'bidang'  => 'MinBa',
                'semester' => 3,
                'urutan'  => 17,
            ],
            [
                'nama'    => 'Hayfa Martiza',
                'nim'     => '2515201003',
                'jabatan' => 'Anggota MinBa',
                'bidang'  => 'MinBa',
                'semester' => 3,
                'urutan'  => 18,
            ],
        ];

        foreach ($pengurusList as $data) {
            Pengurus::create(array_merge($data, ['aktif' => true]));
        }
    }
}
