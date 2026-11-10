<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        Berita::truncate();

        $beritaList = [
            [
                'judul'           => '[CONTOH BERITA] Pelantikan Pengurus HIMA Kebidanan Kabinet Vibidan Periode 2025/2026',
                'kategori'        => 'Berita',
                'isi'             => '<p>🎉 <em>Ini adalah contoh berita yang dapat dihapus atau diedit oleh admin.</em></p><p>Dengan penuh rasa syukur dan semangat, HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai resmi melantik pengurus baru Kabinet Vibidan periode 2025/2026. Pelantikan berlangsung khidmat di Aula Gedung Utama UPTT yang dihadiri oleh Dekan Fakultas Ilmu Kesehatan, dosen pembimbing, dan seluruh mahasiswa Kebidanan.</p><p>Ketua terpilih, Salsa Avrilia Sabri, menyampaikan tekadnya untuk membawa HIMA Kebidanan semakin maju dengan semangat "Level Up, Show Up, Glow Up". "Kami siap bekerja keras, berinovasi, dan memberikan yang terbaik untuk seluruh mahasiswa Kebidanan UPTT," ujarnya dengan penuh semangat.</p><p>Kabinet Vibidan hadir dengan berbagai program kerja inovatif yang berfokus pada pengembangan kompetensi, pengabdian masyarakat, dan penguatan karakter mahasiswa. Semoga amanah ini dapat diemban dengan sepenuh hati.</p>',
                'sematkan_beranda' => true,
                'status'          => 'publish',
                'tanggal_terbit'  => now()->subDays(7),
            ],
            [
                'judul'           => '[CONTOH BERITA] HIMA Kebidanan Ikuti Seminar Nasional Kesehatan Ibu dan Anak',
                'kategori'        => 'Berita',
                'isi'             => '<p>🏥 <em>Ini adalah contoh berita yang dapat dihapus atau diedit oleh admin.</em></p><p>Delegasi HIMA Kebidanan UPTT berhasil mengikuti Seminar Nasional Kesehatan Ibu dan Anak yang diselenggarakan secara hybrid. Sebanyak 8 mahasiswa terpilih mewakili HIMA dalam ajang bergengsi ini.</p><p>Seminar yang mengangkat tema "Transformasi Pelayanan Kebidanan di Era Digital" ini menghadirkan narasumber-narasumber terkemuka dari berbagai instansi kesehatan nasional. Para mahasiswa mendapatkan wawasan baru tentang perkembangan ilmu kebidanan dan teknologi kesehatan terkini.</p><p>Partisipasi dalam seminar ini merupakan salah satu upaya nyata HIMA Kebidanan untuk terus meningkatkan kompetensi anggotanya di bidang akademik, sesuai dengan misi Kabinet Vibidan.</p>',
                'sematkan_beranda' => false,
                'status'          => 'publish',
                'tanggal_terbit'  => now()->subDays(14),
            ],
            [
                'judul'           => '[CONTOH PENGUMUMAN] Pendaftaran Anggota Baru HIMA Kebidanan 2025/2026',
                'kategori'        => 'Pengumuman',
                'isi'             => '<p>📢 <em>Ini adalah contoh pengumuman yang dapat dihapus atau diedit oleh admin.</em></p><p>HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai membuka pendaftaran anggota baru untuk periode 2025/2026. Kesempatan ini terbuka untuk seluruh mahasiswa Kebidanan semester 1 yang ingin bergabung dan berkontribusi dalam organisasi.</p><h3>Syarat Pendaftaran:</h3><ul><li>Mahasiswa aktif Program Studi Kebidanan UPTT</li><li>Memiliki motivasi tinggi untuk berorganisasi</li><li>Bersedia aktif mengikuti kegiatan HIMA</li><li>Mengisi formulir pendaftaran online</li></ul><h3>Waktu Pendaftaran:</h3><p>1 - 15 Oktober 2025</p><p>Segera daftarkan diri Anda dan jadilah bagian dari Kabinet Vibidan! Bersama kita bisa Level Up, Show Up, dan Glow Up! 💜</p>',
                'sematkan_beranda' => true,
                'status'          => 'publish',
                'tanggal_terbit'  => now()->subDays(3),
            ],
        ];

        foreach ($beritaList as $data) {
            $data['slug'] = Str::slug($data['judul']);
            Berita::create($data);
        }
    }
}
