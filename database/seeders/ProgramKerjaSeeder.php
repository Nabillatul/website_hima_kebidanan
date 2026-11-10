<?php

namespace Database\Seeders;

use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProgramKerjaSeeder extends Seeder
{
    public function run(): void
    {
        ProgramKerja::truncate();

        $programList = [
            [
                'judul'     => 'Pembagian Masker Akibat Karhutla',
                'ringkasan' => 'Kegiatan sosial membagikan masker kepada masyarakat terdampak kabut asap kebakaran hutan dan lahan (karhutla).',
                'deskripsi' => '<p>Program kerja ini merupakan bentuk kepedulian HIMA Kebidanan UPTT terhadap masyarakat yang terdampak kabut asap akibat kebakaran hutan dan lahan (karhutla). Kabut asap dapat menyebabkan berbagai gangguan kesehatan pernapasan, terutama bagi kelompok rentan seperti ibu hamil, bayi, dan anak-anak.</p><p>Kegiatan ini melibatkan seluruh anggota HIMA dalam pembagian masker medis berkualitas kepada warga di sekitar area terdampak. Selain membagikan masker, tim kesehatan kami juga memberikan edukasi singkat tentang cara penggunaan masker yang benar dan tips menjaga kesehatan selama musim kabut asap.</p><h3>Tujuan Kegiatan</h3><ul><li>Melindungi masyarakat dari dampak kabut asap karhutla</li><li>Meningkatkan kesadaran tentang pentingnya penggunaan masker</li><li>Menerapkan ilmu kebidanan dalam bentuk pengabdian masyarakat</li></ul>',
                'bidang'    => 'SosMas',
                'status'    => 'publish',
                'urutan'    => 1,
            ],
            [
                'judul'     => 'Penggalangan Donasi Bencana Alam di NTT, Aceh, dan Sumatra',
                'ringkasan' => 'Pengumpulan dan penyaluran bantuan bagi masyarakat terdampak bencana alam di berbagai wilayah Indonesia.',
                'deskripsi' => '<p>HIMA Kebidanan UPTT menyelenggarakan program penggalangan donasi untuk membantu masyarakat yang terdampak bencana alam di Nusa Tenggara Timur (NTT), Aceh, dan beberapa wilayah Sumatra. Bencana alam seperti banjir, longsor, dan gempa bumi telah menyebabkan kerugian besar dan mengganggu kehidupan ribuan keluarga.</p><p>Sebagai mahasiswa kebidanan, kami memiliki tanggung jawab sosial untuk berkontribusi nyata dalam meringankan beban masyarakat yang membutuhkan. Donasi yang terkumpul disalurkan dalam bentuk bahan pokok, perlengkapan bayi dan ibu hamil, obat-obatan, serta kebutuhan mendesak lainnya.</p>',
                'bidang'    => 'SosMas',
                'status'    => 'publish',
                'urutan'    => 2,
            ],
            [
                'judul'     => 'Penggalangan Donasi untuk Korban Galodo di Sumatra Barat',
                'ringkasan' => 'Program bantuan bagi masyarakat yang terdampak banjir bandang (galodo) di Sumatra Barat.',
                'deskripsi' => '<p>Banjir bandang atau yang dikenal dengan galodo di Sumatra Barat telah menimbulkan kerusakan parah dan memakan korban jiwa. HIMA Kebidanan UPTT bergerak cepat untuk mengumpulkan donasi dari civitas akademika dan masyarakat sekitar.</p><p>Bantuan yang disalurkan diprioritaskan untuk ibu hamil, ibu menyusui, bayi, dan anak balita yang merupakan kelompok paling rentan dalam situasi bencana. Program ini juga mencakup distribusi perlengkapan persalinan darurat untuk memastikan keselamatan ibu dan bayi di daerah terdampak.</p>',
                'bidang'    => 'SosMas',
                'status'    => 'publish',
                'urutan'    => 3,
            ],
            [
                'judul'     => 'Penyuluhan Kesehatan tentang Menstruasi di SMP',
                'ringkasan' => 'Edukasi kesehatan reproduksi remaja, kebersihan diri saat menstruasi, dan menghadapi menstruasi pertama tanpa rasa takut.',
                'deskripsi' => '<p>Program penyuluhan ini hadir untuk menjawab kebutuhan edukasi kesehatan reproduksi bagi remaja putri di tingkat Sekolah Menengah Pertama (SMP). Banyak remaja yang belum mendapatkan informasi yang tepat tentang menstruasi, sehingga menimbulkan rasa takut dan malu.</p><p>Tim HIMA Kebidanan UPTT yang dipandu oleh mahasiswi semester akhir memberikan penyuluhan interaktif yang meliputi:</p><ul><li>Penjelasan ilmiah tentang siklus menstruasi</li><li>Tips menjaga kebersihan diri selama menstruasi</li><li>Cara menghadapi nyeri haid</li><li>Tanda-tanda yang perlu diwaspadai</li><li>Pemilihan pembalut yang tepat</li></ul><p>Kegiatan ini disambut antusias oleh para siswa dan pihak sekolah, dengan harapan dapat menghilangkan stigma dan meningkatkan kesehatan reproduksi remaja.</p>',
                'bidang'    => 'Kominfo',
                'status'    => 'publish',
                'urutan'    => 4,
            ],
            [
                'judul'     => 'Video Edukasi Kesehatan Psikologis Ibu Hamil',
                'ringkasan' => 'Produksi video edukasi tentang perubahan emosi, masalah kesehatan mental selama kehamilan, dan pentingnya dukungan profesional.',
                'deskripsi' => '<p>Kehamilan bukan hanya perubahan fisik, tetapi juga perubahan psikologis yang signifikan. Sayangnya, aspek kesehatan mental ibu hamil sering kali kurang mendapat perhatian. Melalui program ini, HIMA Kebidanan UPTT memproduksi serangkaian video edukasi yang informatif dan mudah dipahami.</p><p>Konten video meliputi:</p><ul><li>Perubahan emosi normal selama kehamilan</li><li>Mengenali tanda-tanda baby blues dan depresi pasca persalinan</li><li>Cara mengelola stres dan kecemasan saat hamil</li><li>Pentingnya dukungan keluarga dan tenaga profesional</li><li>Cara mencari bantuan ketika membutuhkan</li></ul><p>Video-video ini disebarluaskan melalui media sosial HIMA Kebidanan UPTT untuk menjangkau ibu hamil dan keluarganya di seluruh Indonesia.</p>',
                'bidang'    => 'Kominfo',
                'status'    => 'publish',
                'urutan'    => 5,
            ],
        ];

        foreach ($programList as $data) {
            $data['slug'] = Str::slug($data['judul']);
            ProgramKerja::create($data);
        }
    }
}
