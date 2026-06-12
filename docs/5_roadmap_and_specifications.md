# JURNALKU - Roadmap & Spesifikasi Teknis (Roadmap & Technical Specifications)

Dokumen ini memetakan tahapan pengembangan aplikasi dan merinci spesifikasi teknis penunjang produksi agar sistem **JURNALKU** siap dikembangkan dan disebarkan ke lingkungan shared hosting.

---

## 1. Roadmap Implementasi Bertahap

Untuk menjamin proses pengembangan yang terstruktur dan meminimalkan bug regresi, proyek JURNALKU dibagi menjadi 7 Milestone bertahap:

```mermaid
gantt
    title Roadmap Implementasi JURNALKU
    dateFormat  YYYY-MM-DD
    section Fondasi & DB
    Inisialisasi Project & Migrasi Database    :active, m1, 2026-06-10, 5d
    section Otentikasi
    Otentikasi & Custom RBAC Middleware        : m2, after m1, 3d
    section Fitur Utama
    Pencatatan Jurnal & Layanan Kompresi WebP  : m3, after m2, 5d
    Review & Monitoring Kunjungan Guru         : m4, after m3, 4d
    section Admin & Log
    Manajemen Master & Audit Logs              : m5, after m4, 4d
    section Dokumen & Notifikasi
    Pembuatan Laporan (PDF/Excel) & Notifikasi : m6, after m5, 4d
    section Rilis
    Pengujian, Optimasi & Deployment cPanel    : m7, after m6, 3d
```

### 1.1 Rincian Milestone
* **Milestone 1: Fondasi & Migrasi Database (Hari 1-5)**
  * Instalasi framework Laravel 12.
  * Pembuatan semua migration table lengkap dengan Foreign Key dan Indexing.
  * Pembuatan Eloquent Models beserta relasi-relasinya (`belongsTo`, `hasMany`).
  * Penulisan DB Seeder untuk mengisi role Admin default.
* **Milestone 2: Otentikasi & Custom RBAC Middleware (Hari 6-8)**
  * Setup modul login, logout, dan manajemen ubah/reset password bawaan Laravel.
  * Pembuatan middleware `RoleMiddleware` dan pembatasan status akun aktif (`EnsureAccountActive`).
  * Konfigurasi Laravel Policy untuk keamanan data record-level.
* **Milestone 3: Modul Jurnal & Layanan Gambar (Hari 9-13)**
  * Pembuatan antarmuka dashboard murid dan form pengisian jurnal (Bento Grid, mobile-first).
  * Pembuatan `ImageService` menggunakan Intervention Image untuk resize 1600px, konversi WebP, kompresi 75%, dan penulisan watermark sederhana.
  * Pembuatan Form Request validator untuk membatasi ukuran gambar maksimal 5MB.
* **Milestone 4: Modul Guru (Review & Monitoring) (Hari 14-17)**
  * Pembuatan dashboard guru pembimbing.
  * Implementasi fitur review jurnal harian (Approve, Edit, Soft Delete).
  * Pembuatan fitur monitoring kunjungan guru lengkap dengan foto dokumentasi.
* **Milestone 5: Modul Admin, Pengumuman & Log Audit (Hari 18-21)**
  * Pembuatan CRUD data master murid (import/export excel), guru (import/export excel), dan perusahaan.
  * Pembuatan modul manajemen pengumuman PKL.
  * Implementasi listener event log audit dan riwayat login otomatis ke database.
* **Milestone 6: Modul Pelaporan & Notifikasi (Hari 22-25)**
  * Integrasi library DomPDF untuk mencetak laporan jurnal siswa dan monitoring guru ke format PDF.
  * Integrasi Laravel Excel untuk mengunduh rekap jurnal guru pembimbing ke format Excel.
  * Implementasi Laravel Database Notification untuk mengirim notifikasi internal ke dashboard pengguna.
* **Milestone 7: Pengujian & Deployment (Hari 26-28)**
  * Pengujian end-to-end (siswa menginput, guru mereview, admin memantau log).
  * Optimasi shared hosting (OPcache, kompilasi asset CSS/JS, optimasi query).
  * Deployment ke cPanel shared hosting menggunakan metode pemisahan folder `public` atau konfigurasi `.htaccess`.

---

## 2. Spesifikasi Teknis Production-Ready

### 2.1 Lingkungan Server Minimum (Server Environment)
* **PHP**: Versi 8.2 atau 8.3.
* **Database**: MySQL 8.0+ / MariaDB 10.4+.
* **Web Server**: Apache / LiteSpeed (standar shared hosting).
* **Ekstensi PHP Wajib Aktif (PHP Extensions)**:
  * `gd` atau `imagick`: Diperlukan oleh Intervention Image untuk manipulasi gambar.
  * `dom`, `xml`, `mbstring`: Diperlukan oleh DomPDF untuk mengonversi HTML ke berkas PDF.
  * `zip`: Diperlukan oleh Laravel Excel untuk memproses arsip file spreadsheet.
  * `bcmath`, `ctype`, `fileinfo`, `openssl`, `pdo_mysql`: Ekstensi bawaan wajib Laravel.

### 2.2 Dependensi Paket Pihak Ketiga (Composer Dependencies)
Berikut adalah daftar library yang harus didefinisikan pada file `composer.json` proyek:

```json
{
    "require": {
        "php": "^8.2",
        "laravel/framework": "^12.0",
        "intervention/image": "^3.0",
        "barryvdh/laravel-dompdf": "^3.0",
        "maatwebsite/excel": "^3.1"
    }
}
```

### 2.3 Konfigurasi Deployment Shared Hosting
Karena shared hosting cPanel menyatukan semua file di bawah root direktori publik `public_html`, struktur folder Laravel disarankan untuk dikonfigurasi sebagai berikut untuk keamanan tingkat tinggi:

1. **Struktur Folder cPanel Aman**:
   ```
   /home/namauser/
   ├── jurnalku-core/         # Seluruh folder Laravel kecuali folder 'public'
   └── public_html/           # Isi dari folder 'public' milik Laravel
   ```
2. **Penyesuaian File `index.php`**:
   Pada file `/home/namauser/public_html/index.php`, sesuaikan path autoloader dan bootstrap ke direktori core:
   ```php
   // Ubah:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   
   // Menjadi:
   require __DIR__.'/../jurnalku-core/vendor/autoload.php';
   $app = require_once __DIR__.'/../jurnalku-core/bootstrap/app.php';
   ```
3. **Izin Folder (Directory Permissions)**:
   Pastikan folder berikut memiliki hak akses writeable (`0775` atau `0755` tergantung kebijakan server hosting):
   * `/home/namauser/jurnalku-core/storage/`
   * `/home/namauser/jurnalku-core/bootstrap/cache/`
