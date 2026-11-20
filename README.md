# Sistem Informasi Profil & Pendaftaran Online SD Purba Adhi Suta

Aplikasi web dinamis yang dikembangkan sebagai proyek Tugas Akhir Program Studi D3 Teknik Informatika (STMIK Widya Utama Purwokerto). Sistem ini mengintegrasikan halaman profil informasi sekolah dengan modul pendaftaran peserta didik baru secara online serta dashboard admin untuk pengelolaan data.

## Fitur Utama

- **Portal Informasi Sekolah:** Halaman beranda, profil sekolah, dan informasi fasilitas (`index.html`, `profil.html`, `fasilitas.html`).
- **Pendaftaran Siswa Online:** Formulir pendaftaran peserta didik baru dilengkapi fitur unggah dokumen persyaratan seperti Akta Kelahiran, Kartu Keluarga, dan Pas Foto (`pendaftaran.php`).
- **Autentikasi & Dashboard Admin:** Halaman login administrator (`login.php`) untuk memantau, mengubah, dan mengelola data pendaftar masuk secara penuh (`dashboard.php` & modul CRUD).

## Teknologi yang Digunakan

- **Front-End:** HTML5, CSS3, Bootstrap, JavaScript
- **Back-End:** PHP (Native)
- **Database:** MySQL (phpMyAdmin)
- **Web Server Lokal:** Apache (XAMPP)

## Cara Menjalankan di Komputer Lokal (XAMPP)

1. Salin atau clone repositori ini ke dalam direktori `C:\xampp\htdocs\SDPurbaAdhiSuta`.
2. Jalankan layanan **Apache** dan **MySQL** pada XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih menu **Import**, lalu unggah file `sekolah_dasar_pas.sql` (database `sekolah_dasar_pas` akan otomatis dibuat beserta tabel dan akun demo).
4. Buka aplikasi melalui browser di `http://localhost/SDPurbaAdhiSuta`.

## Akun Demo Admin

- **Username:** `admin`
- **Password:** `admin123`
