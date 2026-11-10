<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        Agenda::truncate();

        Agenda::create([
            'nama_kegiatan'      => '[CONTOH] Rapat Koordinasi Pengurus HIMA Kabinet Vibidan',
            'tanggal'            => now()->addDays(7)->format('Y-m-d'),
            'waktu_mulai'        => '14:00:00',
            'waktu_selesai'      => '17:00:00',
            'lokasi'             => 'Ruang Rapat Gedung Kebidanan UPTT',
            'keterangan'         => 'Rapat koordinasi bulanan untuk membahas perkembangan program kerja dan evaluasi kegiatan yang telah berlangsung.',
            'persyaratan_peserta' => 'Seluruh pengurus HIMA Kebidanan wajib hadir. Harap membawa laporan perkembangan bidang masing-masing.',
            'status'             => 'akan_datang',
        ]);

        Agenda::create([
            'nama_kegiatan'      => '[CONTOH] Penyuluhan Kesehatan Reproduksi Remaja',
            'tanggal'            => now()->addDays(21)->format('Y-m-d'),
            'waktu_mulai'        => '08:00:00',
            'waktu_selesai'      => '12:00:00',
            'lokasi'             => 'SMPN 1 Bangkinang, Riau',
            'keterangan'         => 'Program penyuluhan kesehatan reproduksi untuk remaja putri kelas 7 dan 8. Kegiatan meliputi pemaparan materi, tanya jawab, dan pembagian leaflet.',
            'persyaratan_peserta' => 'Terbuka untuk seluruh anggota HIMA yang ingin berpartisipasi. Berpakaian almamater dan hadir 30 menit sebelum kegiatan dimulai.',
            'status'             => 'akan_datang',
        ]);
    }
}
