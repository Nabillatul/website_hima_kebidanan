<?php

namespace Database\Seeders;

use App\Models\ArtikelEdukasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArtikelEdukasiSeeder extends Seeder
{
    public function run(): void
    {
        ArtikelEdukasi::truncate();

        $artikelList = [
            [
                'judul'            => '[CONTOH] Mengenal Tanda Bahaya Kehamilan yang Harus Diwaspadai',
                'kategori'         => 'Kehamilan',
                'isi'              => '<p>⚕️ <em>Ini adalah contoh artikel edukasi yang dapat dihapus atau diedit oleh admin.</em></p><p>Kehamilan adalah momen istimewa yang penuh kebahagiaan. Namun, penting bagi setiap ibu hamil untuk mengenali tanda-tanda bahaya yang mungkin mengancam keselamatan ibu dan janin. Deteksi dini adalah kunci untuk mencegah komplikasi yang lebih serius.</p><h2>Tanda Bahaya yang Perlu Diwaspadai</h2><h3>1. Perdarahan Vagina</h3><p>Perdarahan pada trimester pertama dapat menandakan keguguran atau kehamilan ektopik. Pada trimester kedua dan ketiga, perdarahan bisa mengindikasikan plasenta previa atau solusio plasenta. Segera hubungi tenaga kesehatan jika mengalami perdarahan.</p><h3>2. Tekanan Darah Tinggi Disertai Pembengkakan</h3><p>Tekanan darah di atas 140/90 mmHg disertai pembengkakan pada wajah, tangan, atau kaki dapat merupakan tanda preeklamsia. Kondisi ini memerlukan penanganan medis segera.</p><h3>3. Gerakan Janin Berkurang</h3><p>Normalnya, ibu hamil dapat merasakan gerakan janin minimal 10 kali dalam 12 jam. Jika gerakan berkurang secara signifikan, segera konsultasikan ke bidan atau dokter.</p><h3>4. Demam Tinggi</h3><p>Demam di atas 38°C selama kehamilan dapat berbahaya bagi janin. Segera cari pertolongan medis untuk mengetahui penyebab dan mendapatkan penanganan yang tepat.</p><h3>5. Sakit Kepala Hebat dan Penglihatan Kabur</h3><p>Gejala ini bisa menjadi tanda preeklamsia berat atau eklamsia yang merupakan kondisi darurat medis.</p><h2>Kapan Harus ke Dokter/Bidan?</h2><p>Jangan menunggu sampai kondisi memburuk. Segera cari pertolongan jika mengalami salah satu tanda di atas. Pemeriksaan antenatal care (ANC) yang rutin juga sangat penting untuk memantau kesehatan ibu dan janin.</p>',
                'sumber_referensi' => "1. Kementerian Kesehatan RI. (2020). Pedoman Pelayanan Antenatal Terpadu.\n2. WHO. (2016). WHO Recommendations on Antenatal Care for a Positive Pregnancy Experience.\n3. POGI (Perkumpulan Obstetri dan Ginekologi Indonesia). Panduan Klinis.",
                'penulis'          => 'Tim Edukasi HIMA Kebidanan UPTT',
                'status'           => 'publish',
                'tanggal_terbit'   => now()->subDays(5),
            ],
            [
                'judul'            => '[CONTOH] Merawat Bayi Baru Lahir: Panduan Lengkap untuk Ibu Muda',
                'kategori'         => 'Bayi Baru Lahir',
                'isi'              => '<p>👶 <em>Ini adalah contoh artikel edukasi yang dapat dihapus atau diedit oleh admin.</em></p><p>Menyambut kelahiran si kecil adalah momen yang paling dinantikan. Namun, bagi ibu yang baru pertama kali memiliki bayi, merawat bayi baru lahir bisa terasa menantang. Panduan ini akan membantu Anda memahami kebutuhan dasar bayi di hari-hari pertama kehidupannya.</p><h2>Perawatan Tali Pusat</h2><p>Tali pusat bayi baru lahir perlu dirawat dengan benar agar tidak terjadi infeksi. Beberapa hal yang perlu diperhatikan:</p><ul><li>Jaga agar tali pusat tetap bersih dan kering</li><li>Biarkan terbuka agar mendapat udara (jangan ditutup dengan perban)</li><li>Hindari merendam bayi dalam bak mandi sebelum tali pusat terlepas</li><li>Tali pusat biasanya akan lepas sendiri dalam 1-2 minggu</li></ul><h2>Menyusui</h2><p>ASI eksklusif adalah nutrisi terbaik untuk bayi. Berikan ASI sesering mungkin, sekitar 8-12 kali sehari pada bulan pertama. Pastikan bayi mendapatkan posisi menyusu yang tepat untuk mencegah puting lecet.</p><h2>Memandikan Bayi</h2><p>Sebelum tali pusat terlepas, bersihkan bayi dengan lap lembab. Setelah tali pusat lepas, bayi boleh dimandikan dalam air hangat. Mandikan dengan lembut, jaga agar air tidak masuk ke telinga dan mata bayi.</p><h2>Tidur yang Aman</h2><p>Letakkan bayi terlentang di tempat tidur yang keras dan rata. Hindari menggunakan bantal, selimut tebal, atau boneka di sekitar bayi saat tidur untuk mencegah risiko SIDS (Sudden Infant Death Syndrome).</p><h2>Tanda Bayi Sehat</h2><ul><li>Buang air kecil minimal 6 kali sehari</li><li>Berat badan bertambah setelah hari ke-5</li><li>Aktif bergerak dan menangis dengan kuat</li><li>Kulit berwarna merah muda</li></ul>',
                'sumber_referensi' => "1. IDAI (Ikatan Dokter Anak Indonesia). Panduan Perawatan Bayi Baru Lahir.\n2. Kemenkes RI. (2019). Buku Kesehatan Ibu dan Anak.\n3. WHO. Newborn Care Recommendations.",
                'penulis'          => 'Tim Edukasi HIMA Kebidanan UPTT',
                'status'           => 'publish',
                'tanggal_terbit'   => now()->subDays(10),
            ],
        ];

        foreach ($artikelList as $data) {
            $data['slug'] = Str::slug($data['judul']);
            ArtikelEdukasi::create($data);
        }
    }
}
