<?php

namespace Database\Seeders;

use App\Models\ProfilHima;
use Illuminate\Database\Seeder;

class ProfilHimaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilHima::updateOrCreate(
            ['id' => 1],
            [
                'nama_organisasi'    => 'HIMA Kebidanan',
                'nama_kabinet'       => 'Kabinet Vibidan',
                'tagline'            => 'Level Up, Show Up, Glow Up',
                'profil'             => 'Himpunan Mahasiswa (HIMA) Kebidanan Universitas Pahlawan Tuanku Tambusai adalah organisasi kemahasiswaan yang mewadahi seluruh mahasiswa program studi Kebidanan. Kami berkomitmen untuk mengembangkan potensi mahasiswa di bidang akademik, organisasi, dan pengabdian kepada masyarakat.',
                'visi'               => 'Mewujudkan HIMA Kebidanan yang progresif, inovatif, solid, dan berintegritas sebagai wadah pengembangan potensi mahasiswa yang unggul dalam bidang akademik, organisasi, serta pengabdian kepada masyarakat.',
                'misi'               => [
                    'Level Up: Meningkatkan kualitas diri, potensi, kompetensi, kreativitas, kepemimpinan, dan prestasi mahasiswa Kebidanan.',
                    'Show Up: Berani berkontribusi, aktif berorganisasi, menyampaikan aspirasi, dan menunjukkan gagasan positif.',
                    'Glow Up: Bertumbuh dan menginspirasi, membentuk mahasiswa yang percaya diri, berkarakter, dan profesional.',
                    'Memperkuat solidaritas yang harmonis, kolaboratif, dan bertanggung jawab antaranggota HIMA dan seluruh mahasiswa Kebidanan.',
                    'Meningkatkan kepedulian sosial melalui edukasi kesehatan dan pengabdian masyarakat, khususnya kesehatan ibu dan anak.',
                    'Mewujudkan organisasi yang transparan dan inovatif melalui tata kelola, komunikasi, dan publikasi informasi yang baik.',
                ],
                'tujuan'             => "1. Menjadi wadah pengembangan potensi, minat, bakat, dan kepemimpinan mahasiswa Kebidanan.\n2. Meningkatkan keaktifan, kreativitas, prestasi, dan rasa percaya diri mahasiswa.\n3. Mempererat persaudaraan dan solidaritas seluruh mahasiswa Kebidanan.\n4. Mendorong kontribusi nyata dalam edukasi dan pengabdian kesehatan masyarakat.\n5. Mewujudkan HIMA yang profesional, aspiratif, bertanggung jawab, dan berdampak positif.",
                'email'              => 'hima.kebidanan@uptt.ac.id',
                'instagram'          => 'https://instagram.com/hima.kebidanan.uptt',
                'whatsapp'           => '6281234567890',
                'alamat_sekretariat' => 'Sekretariat HIMA Kebidanan, Gedung Fakultas Ilmu Kesehatan, Universitas Pahlawan Tuanku Tambusai, Bangkinang, Riau',
            ]
        );
    }
}
