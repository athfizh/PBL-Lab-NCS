# PBL Lab NCS: Website Laboratorium Network & Cyber Security

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-14%2B-316192?style=for-the-badge&logo=postgresql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-2.x-885630?style=for-the-badge&logo=composer&logoColor=white)

**Website profil Laboratorium Network & Cyber Security, JTI Politeknik Negeri Malang.** Dibangun sebagai proyek Project-Based Learning mata kuliah Desain Pemrograman, memakai PHP native dengan arsitektur MVC sederhana dan PostgreSQL sebagai basis data.

Repo ini adalah hasil pemisahan dari folder `PBL_LAB_NCS_TI-2A` agar kode, riwayat, dan dokumentasinya berdiri sendiri.

---

## Tentang Project

Laboratorium NCS membutuhkan satu tempat untuk menampilkan profil, kegiatan, penelitian, pengabdian, dan dokumen anggotanya. Sebelumnya informasi tersebar di beberapa berkas dan tidak terhubung. Sistem ini menyatukannya dalam satu situs dengan halaman publik dan panel admin.

Dikerjakan sebagai proyek kelompok semester 3. Fokus pekerjaan: struktur aplikasi, halaman publik, panel admin, dan koneksi basis data.

---

## Fitur Utama

| Fitur | Keterangan |
|---|---|
| **Halaman Publik** | Profil laboratorium, berita, agenda, galeri, dan halaman kontak |
| **Panel Admin** | Pengelolaan berita, agenda, dokumen, galeri, dan data pengelola |
| **Data Penelitian & Pengabdian** | Pencatatan penelitian dan pengabdian dosen beserta dokumen pendukung |
| **Konsultasi** | Formulir konsultasi yang masuk ke panel admin |
| **Rekomendasi Tim** | Penyusunan rekomendasi anggota tim berdasarkan kebutuhan |
| **Arsip Dokumen** | Kategori dan pengelolaan dokumen umum laboratorium |
| **Autentikasi** | Login admin dengan middleware penjaga sesi |
| **Email** | Pengiriman email memakai PHPMailer |

---

## Arsitektur

```text
Browser
   |
   v
public/index.php  ->  Router (app/config/routes.php)
   |
   +-- Controller (app/controllers)  ->  Model (app/models)
   +-- Middleware (app/middleware)   ->  AuthMiddleware
   |
   v
PostgreSQL (PDO, core/database.php)
   |
   v
View (app/views: public, templates, components)
```

Pola yang dipakai: front controller di `public/index.php`, router statis, controller per domain, model per tabel, dan view terpisah untuk halaman publik serta template admin.

---

## Tech Stack

| Layer | Teknologi |
|---|---|
| **Language** | PHP 8.x (native, tanpa framework) |
| **Database** | PostgreSQL 14+ via PDO |
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap 5 |
| **Template** | PHP view files dengan komponen terpisah |
| **Email** | PHPMailer |
| **Dependency** | Composer |
| **Version Control** | Git & GitHub |

---

## Struktur Repository

```text
PBL-Lab-NCS/
├── app/
│   ├── config/         # Routes, konfigurasi aplikasi
│   ├── controllers/    # 19 controller (admin, publik, auth)
│   ├── helpers/        # Fungsi bantu
│   ├── middleware/     # AuthMiddleware
│   ├── models/         # 15 model (Berita, Agenda, Penelitian, dll.)
│   ├── services/       # Email, File, Image service
│   └── views/          # public, templates, components, errors
├── core/               # app, config, controller, database (inti MVC)
├── database/
│   └── migrations/     # Migrasi tambahan
├── public/             # Entry point, aset, uploads
├── Dokumen PBL/        # Dokumen pendukung proyek
├── vendor/             # Dependensi Composer
├── .htaccess
├── composer.json
└── index.php
```

---

## Cara Menjalankan

**Prasyarat:** PHP 8.x, PostgreSQL 14+, Composer, web server (Apache/Nginx atau Laragon/XAMPP).

```bash
# 1. Clone repository
git clone https://github.com/athfizh/PBL-Lab-NCS.git
cd PBL-Lab-NCS

# 2. Install dependencies
composer install

# 3. Buat database
#    createdb lab_ncs_db

# 4. Sesuaikan kredensial di core/config.php
#    define('DB_DRIVER', 'pgsql');
#    define('DB_HOST', '127.0.0.1');
#    define('DB_PORT', '5432');
#    define('DB_NAME', 'lab_ncs_db');
#    define('DB_USER', 'postgres');
#    define('DB_PASS', '...');

# 5. Jalankan
php -S localhost:8000 -t public
```

Buka `http://localhost:8000`.

> **Catatan keamanan:** kredensial basis data disimpan di konfigurasi lokal, bukan di kode yang di-commit. Sesuaikan sebelum menjalankan.

---

## Konfigurasi Basis Data

| Konstanta | Nilai contoh | Keterangan |
|---|---|---|
| `DB_DRIVER` | `pgsql` | Driver PDO |
| `DB_HOST` | `127.0.0.1` | Host database |
| `DB_PORT` | `5432` | Port PostgreSQL |
| `DB_NAME` | `lab_ncs_db` | Nama database |
| `DB_USER` | `postgres` | Pengguna database |

Koneksi memakai PDO dengan `ERRMODE_EXCEPTION` dan `FETCH_ASSOC` default.

---

## Referensi

| Referensi | Tautan |
|---|---|
| PHP Documentation | [Docs](https://www.php.net/docs.php) |
| PostgreSQL Documentation | [Docs](https://www.postgresql.org/docs/) |
| Bootstrap 5 | [Docs](https://getbootstrap.com/docs/5.3/) |
| PHPMailer | [Repo](https://github.com/PHPMailer/PHPMailer) |
| PDO | [Docs](https://www.php.net/manual/en/book.pdo.php) |

---

## Author

**Athaulla Hafizh** (D-IV Teknik Informatika, Politeknik Negeri Malang)

Proyek kelompok mata kuliah Desain Pemrograman, semester 3.

[![Email](https://img.shields.io/badge/Email-D14836?style=flat-square&logo=gmail&logoColor=white)](mailto:athaullahafizh@gmail.com)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0077B5?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/athaullahafizh/)
[![Portfolio](https://img.shields.io/badge/Portfolio-111111?style=flat-square&logo=googlechrome&logoColor=white)](https://athfizh.github.io/portofolio-athaulla-hafizh/)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/athfizh)
