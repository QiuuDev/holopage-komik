# HoloPage Komik (V1)

Platform katalog dan pembaca komik berbasis web menggunakan **PHP Native** dan **MySQL**, dilengkapi akun pengguna, interaksi pembaca (komentar, favorit/like), halaman baca chapter, dan panel admin untuk mengunggah komik serta chapter baru.

> **Versi Terbaru Tersedia:** Pengembangan lanjutan dengan animasi *PageFlip* dan pengalaman baca baru tersedia di [QiuuDev/holopage-v2](https://github.com/QiuuDev/holopage-v2).

## Fitur Utama

- **Katalog & Detail Komik:** halaman beranda katalog (`index.php`), detail komik (`details.php`), dan pembaca chapter (`read.php`).
- **Akun & Profil Pembaca:** registrasi (`register.php`), login (`login.php`), manajemen sesi (`controllers/AuthController.php`), dan halaman profil (`profile.php`).
- **Interaksi Pembaca:** pengelolaan interaksi seperti komentar, like, dan daftar favorit melalui `controllers/InteractionController.php`.
- **Panel Admin (`admin/`):** dashboard admin (`admin/index.php`), unggah judul komik baru (`admin/upload_comic.php`), dan unggah chapter (`admin/upload_chapter.php`).

## Tech Stack

- **Backend:** PHP Native (PDO/MySQLi)
- **Database:** MySQL (`config/database.php`)
- **Frontend:** HTML, CSS (`assets/css/style.css`), JavaScript

## Struktur Proyek

```text
holopage-komik/
├── index.php / details.php / read.php / profile.php
├── login.php / register.php / create_admin.php
├── admin/                  # Dashboard admin, upload komik, & upload chapter
├── controllers/            # AuthController.php & InteractionController.php
├── config/database.php     # Konfigurasi koneksi database
├── includes/               # Layout header & footer
├── assets/css/style.css    # Stylesheet utama
└── GITHUB_SETUP.md         # Catatan setup environment & keamanan
```

## Cara Menjalankan

1. Clone repositori ke direktori web server lokal (misalnya `htdocs/holopage-komik` pada XAMPP atau `www/holopage-komik` pada Laragon).
2. Buat database MySQL dan sesuaikan koneksi di `config/database.php` (mendukung environment variable `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`).
3. Buat folder penyimpanan unggahan sesuai kebutuhan izin tulis server.
4. Set `ADMIN_USERNAME` dan `ADMIN_PASSWORD` sebelum menjalankan `create_admin.php` (pastikan skrip ini tidak diekspos di produksi).
5. Buka aplikasi di `http://localhost/holopage-komik`.

> Lihat [GITHUB_SETUP.md](GITHUB_SETUP.md) untuk detail konfigurasi dan berkas lokal yang dikecualikan.

---

Proyek oleh [Muhammad Qodri (@QiuuDev)](https://github.com/QiuuDev)
