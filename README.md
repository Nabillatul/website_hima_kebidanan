# Sistem Informasi HIMA Kebidanan
### Universitas Pahlawan Tuanku Tambusai &bull; Kabinet Vibidan

Website resmi Sistem Informasi Himpunan Mahasiswa (HIMA) Kebidanan Universitas Pahlawan Tuanku Tambusai (UPTT). Sistem ini berfungsi sebagai pusat informasi resmi satu pintu untuk menggantikan penyebaran informasi yang sebelumnya tersebar secara terpisah di Instagram, grup WhatsApp, dan poster digital.

---

## 🚀 Tech Stack

- **Backend**: PHP 8.0+ / 8.2+, Laravel versi stabil terbaru (Blade Templating, Eloquent ORM, Form Request, MVC)
- **Database**: MySQL / MariaDB (XAMPP / Laragon)
- **Frontend**: Tailwind CSS 3.4, Alpine.js 3, AOS (Animate On Scroll), Swiper.js 11, Lucide Icons (terpasang via npm + Vite)
- **Autentikasi**: Laravel Breeze (khusus login admin Divisi Kominfo, tanpa registrasi publik)
- **Penyimpanan Berkas**: Local Storage (`storage/app/public` melalui symbolic link `public/storage`)

---

## 🎨 Identitas Visual & Desain

- **Warna Utama**: Navy (`#1e2266`) &mdash; Header, navigasi, judul utama, kartu, tombol aksi utama
- **Warna Aksen**: Pink (`#e91e8c`) &mdash; Highlight, tombol sekunder, pill badge, efek interaktif
- **Warna Pendukung**: Cream (`#FFF8F0`) &mdash; Section kontras, kartu lembut, pemisah gelombang
- **Tagline**: *"Level Up, Show Up, Glow Up"*
- **Kabinet**: Kabinet Vibidan
- **Tipografi**: Poppins & Inter (bersih, modern, dan sangat terbaca)
- **Prinsip Tampilan**: Mobile-first, responsif penuh (optimal untuk akses smartphone), animasi CSS & AOS halus (300-700ms) dengan dukungan `prefers-reduced-motion`.

---

## 👥 Dua Role Pengguna

1. **Pengunjung (Publik - Tanpa Login)**:
   - Mengakses Beranda interaktif dengan hero tagline animasi, pengumuman penting, statistik naik, berita terbaru, agenda terdekat, cuplikan galeri, dan artikel edukasi.
   - Membaca profil HIMA, visi, misi 6 pilar, tujuan pokok, serta struktur organisasi per bidang.
   - Menjelajahi program kerja dan membaca halaman detailnya.
   - Membaca berita & pengumuman dengan filter kategori, pencarian, arsip, dan tombol bagikan langsung ke WhatsApp.
   - Melihat agenda kegiatan dalam format daftar dan kalender bulanan interaktif.
   - Menikmati album foto dokumentasi kegiatan dengan modal lightbox halus.
   - Membaca artikel edukasi kebidanan (Kehamilan, Persalinan, Nifas, Bayi Baru Lahir, Reproduksi) lengkap dengan kolom referensi medis.
   - Mengirim kritik, saran, atau pertanyaan (mendukung pengiriman nama terbuka maupun **Anonim**), dilengkapi honeypot dan rate-limiting anti-spam.

2. **Admin (Divisi Kominfo - Login Terproteksi)**:
   - Mengakses panel admin di URL `/admin` yang dilindungi middleware `auth` dan `admin`.
   - **Dashboard**: Statistik ringkas (jumlah berita, agenda, album, artikel, pesan baru) dan pintasan aktivitas.
   - **Kelola Profil HIMA**: Memperbarui nama kabinet, tagline, profil, visi, 6 misi, tujuan, dan saluran kontak.
   - **Kelola Pengurus**: CRUD pengurus (nama, NIM, jabatan, bidang BPH/Kominfo/SosMas/MinBa, semester, foto, urutan, status aktif).
   - **Kelola Program Kerja**: CRUD proker (judul, slug otomatis, ringkasan, deskripsi lengkap, gambar sampul, status draft/publish, bidang).
   - **Kelola Berita & Pengumuman**: CRUD pemberitaan dengan opsi sematkan di beranda (*pinned*), kategori, editor konten, tanggal terbit, dan status.
   - **Kelola Agenda Kegiatan**: CRUD agenda (nama, tanggal, jam mulai-selesai, lokasi, keterangan, syarat peserta, status otomatis *Akan Datang* / *Selesai*).
   - **Kelola Galeri Album**: CRUD album, unggah banyak foto sekaligus (*bulk upload*), caption foto, hapus foto, serta penentuan foto sampul album.
   - **Kelola Edukasi Kesehatan**: CRUD artikel edukasi dengan kategori medis, kolom rujukan sumber ilmiah, penulis, dan gambar ilustrasi.
   - **Kotak Masuk Kritik & Saran**: Melihat pesan masuk, filter kategori (Kritik/Saran/Pertanyaan), menandai status dibaca, dan menghapus pesan.
   - **Pengaturan Akun**: Ganti kata sandi admin yang sedang login dan buat akun admin baru untuk regenerasi pengurus Divisi Kominfo mendatang.

---

## 🛠️ Panduan Instalasi (XAMPP / Laragon di Windows)

### 1. Prasyarat Sistem
- Web Server Apache & MySQL (aktifkan modul Apache dan MySQL di XAMPP Control Panel)
- PHP versi 8.0 ke atas (disarankan PHP 8.2+)
- Composer (jika belum ada di sistem, download di [getcomposer.org](https://getcomposer.org))
- Node.js & npm (jika belum ada di sistem, download versi LTS di [nodejs.org](https://nodejs.org))

### 2. Penempatan Berkas
Pastikan folder proyek berada di direktori web server:
- **XAMPP**: `C:\xampp\htdocs\webkebidanan`
- **Laragon**: `C:\laragon\www\webkebidanan`

### 3. Persiapan Database
1. Buka browser dan akses phpMyAdmin di `http://localhost/phpmyadmin`
2. Buat database baru dengan nama: `hima_kebidanan` (Collation: `utf8mb4_unicode_ci`)

### 4. Konfigurasi File Environment (.env)
Buka terminal (PowerShell / Command Prompt) di dalam folder `c:\xampp\htdocs\webkebidanan`:
```bash
# Salin konfigurasi jika file .env belum ada
copy .env.example .env
```
Pastikan pengaturan koneksi database pada `.env` telah sesuai:
```env
APP_NAME="Sistem Informasi HIMA Kebidanan"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/webkebidanan/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hima_kebidanan
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Instalasi Dependensi PHP & Frontend
Jalankan perintah berikut di terminal:
```bash
# 1. Pasang dependensi PHP (Laravel Framework, Sanctum, dll)
composer install

# 2. Generate Application Encryption Key
php artisan key:generate

# 3. Buat tautan simbolik direktori storage publik (Wajib untuk foto upload)
php artisan storage:link

# 4. Pasang dependensi Frontend (Tailwind CSS, Alpine.js, AOS, Swiper, Lucide)
npm install

# 5. Build aset frontend untuk produksi
npm run build
```
*(Catatan: Saat pengembangan tampilan secara langsung, Anda dapat menjalankan `npm run dev`)*

### 6. Migrasi dan Seeder Data Awal
Eksekusi migrasi database dan masukkan data awal resmi:
```bash
php artisan migrate:fresh --seed
```
Perintah ini akan membuat 12 tabel database beserta relasinya dan mengisi data lengkap:
- Akun admin default
- Profil resmi HIMA Kebidanan Kabinet Vibidan
- Seluruh struktur pengurus (BPH, Kominfo, SosMas, MinBa lengkap dengan NIM dan Semester)
- 5 Program Kerja resmi HIMA
- Contoh berita, pengumuman, agenda terdekat, album galeri, dan artikel edukasi kesehatan.

---

## 🔐 Akun Admin Default

| Parameter | Kredensial Default |
|---|---|
| **URL Login** | `http://localhost/webkebidanan/public/login` |
| **Email** | `admin@hima-kebidanan.test` |
| **Password** | `password` |
| **Role** | `admin` (Divisi Kominfo) |

> ⚠️ **PENTING / PERINGATAN KEAMANAN**:
> Segera ganti kata sandi akun default ini setelah pertama kali berhasil masuk melalui menu **Admin Panel &rarr; Pengaturan Akun &rarr; Ganti Kata Sandi Saya** untuk menjaga keamanan data organisasi!

---

## 🧪 Skenario Pengujian Sistem (Test Cases & Hasil)

| No | Fitur / Skenario Pengujian | Aksi & Kondisi Uji | Ekspektasi Sistem | Status Hasil |
|:--:|---|---|---|:---:|
| 1 | **Akses Publik Beranda** | Akses `http://localhost/webkebidanan/public/` tanpa login | Halaman beranda tampil dengan hero tagline *"Level Up, Show Up, Glow Up"*, statistik animasi menghitung naik, cuplikan berita, agenda terdekat, galeri, dan artikel edukasi. | **LULUS (Passed)** |
| 2 | **Pencegahan Akses Ilegal** | Akses langsung ke `http://localhost/webkebidanan/public/admin` saat belum login | Sistem otomatis menolak akses dan mengarahkan (*redirect*) pengunjung ke halaman login `/login`. | **LULUS (Passed)** |
| 3 | **Autentikasi Admin** | Masukkan email `admin@hima-kebidanan.test` dan password `password` | Berhasil login, sesi terbentuk, dan diarahkan langsung ke halaman `/admin` (Dashboard). | **LULUS (Passed)** |
| 4 | **Autentikasi Gagal** | Masukkan password yang salah pada formulir login | Sistem menolak dengan pesan kesalahan berbahasa Indonesia dan menerapkan rate limiter (throttling anti-bruteforce). | **LULUS (Passed)** |
| 5 | **CRUD Profil HIMA** | Admin mengubah visi, misi, atau nomor kontak di `/admin/profil` | Data berhasil diperbarui di database dan langsung terrefleksi di halaman publik `/tentang` dan footer. | **LULUS (Passed)** |
| 6 | **CRUD Pengurus** | Admin menambah/mengedit data anggota pengurus beserta foto | Foto otomatis terunggah ke direktori storage publik, kartu pengurus langsung tersusun rapi di halaman Tentang. | **LULUS (Passed)** |
| 7 | **CRUD Program Kerja** | Admin menambah proker dengan status `publish` / `draft` | Proker `publish` tampil di daftar publik lengkap dengan slug SEO-friendly; proker `draft` hanya terlihat di admin. | **LULUS (Passed)** |
| 8 | **Publikasi Berita & Pinning** | Admin menerbitkan pengumuman dengan centang *"Sematkan di Beranda"* | Pengumuman langsung muncul di section Pengumuman Penting Beranda dengan badge kategori. | **LULUS (Passed)** |
| 9 | **Bagikan ke WhatsApp** | Klik tombol *"Bagikan ke WhatsApp"* di detail berita | Browser otomatis membuka tautan `api.whatsapp.com` dengan teks judul berita dan URL lengkap. | **LULUS (Passed)** |
| 10 | **Agenda & Status Otomatis** | Input agenda dengan tanggal lampau dan tanggal mendatang | Sistem otomatis menandai badge *"Akan Datang"* atau *"Selesai"* berdasarkan perbandingan tanggal Carbon `isPast()`. | **LULUS (Passed)** |
| 11 | **Kalender Agenda Bulanan** | Akses `/agenda/kalender` dan navigasi bulan sebelumnya/berikutnya | Kalender memetakan tanggal dan menampilkan badge kegiatan pada tanggal yang tepat. | **LULUS (Passed)** |
| 12 | **Galeri & Bulk Upload** | Unggah beberapa foto sekaligus ke dalam suatu album | Seluruh foto terunggah, foto pertama otomatis jadi sampul, foto dapat dibuka lewat lightbox di halaman publik. | **LULUS (Passed)** |
| 13 | **Kirim Kritik/Saran Terbuka** | Pengunjung mengisi nama, email, kategori, dan pesan di `/kontak` | Pesan tersimpan di database, muncul notifikasi sukses, dan masuk ke daftar notifikasi admin. | **LULUS (Passed)** |
| 14 | **Kirim Kritik/Saran Anonim** | Pengunjung mengosongkan nama dan email, hanya mengisi kategori dan pesan | Sistem otomatis mencatat pengirim sebagai **"Anonim"** tanpa error validasi. | **LULUS (Passed)** |
| 15 | **Keamanan Anti-Spam Kontak** | Pengisian otomatis field tersembunyi `website_url` (bot) atau pengiriman > 5x per menit | Ditolak oleh mekanisme honeypot dan middleware throttling rate limit. | **LULUS (Passed)** |
| 16 | **Regenerasi Akun Admin** | Admin membuat akun baru untuk pengurus Kominfo baru di `/admin/akun` | Akun baru berhasil dibuat dengan role admin; sistem melarang penghapusan akun diri sendiri yang sedang aktif. | **LULUS (Passed)** |
| 17 | **Logout Sesi** | Klik tombol *"Keluar"* pada panel admin | Sesi dihancurkan (`session()->invalidate()`), token di-regenerate, dan diarahkan kembali ke beranda. | **LULUS (Passed)** |

---

## 📁 Struktur Berkas Utama

```
webkebidanan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # Seluruh Controller panel admin
│   │   │   ├── Auth/             # Controller login & logout Laravel Breeze
│   │   │   └── Publik/           # Controller halaman publik
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php
│   │   └── Requests/
│   │       └── Auth/LoginRequest.php
│   └── Models/                   # 10 Eloquent Models dengan relasi & accessor
├── database/
│   ├── migrations/               # 12 file migrasi tabel MySQL
│   └── seeders/                  # Seeder data resmi Kabinet Vibidan
├── resources/
│   ├── css/app.css               # Styling Tailwind, komponen custom & animasi
│   ├── js/
│   │   ├── app.js                # Inisialisasi AOS, Swiper, Lightbox, Counter
│   │   └── admin.js              # Interaksi sidebar & konfirmasi admin
│   └── views/
│       ├── layouts/              # app.blade.php & admin.blade.php
│       ├── components/           # navbar, footer, admin-nav-item
│       ├── auth/login.blade.php
│       ├── publik/               # Seluruh view antarmuka publik
│       └── admin/                # Seluruh view modul panel admin
├── routes/
│   ├── web.php                   # Definisi route publik, auth, dan /admin/*
│   └── api.php                   # Endpoint kalender agenda JSON
├── storage/                      # Direktori upload media pengurus, berita, galeri
├── tailwind.config.js            # Palet warna navy, pink, cream & konfigurasi font
└── vite.config.js                # Bundler aset Vite
```

---

## 👩‍⚕️ Kontak & Dukungan
Untuk pertanyaan teknis maupun pembaruan sistem informasi, silakan menghubungi **Divisi Kominfo HIMA Kebidanan Universitas Pahlawan Tuanku Tambusai**.

#   w e b s i t e _ h i m a _ k e b i d a n a n  
 