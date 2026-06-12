# JURNALKU - Arsitektur Perangkat Lunak & Keamanan (Software Architecture & Security)

Dokumen ini merinci rancangan arsitektur perangkat lunak, struktur direktori Laravel 12, pembagian hak akses (RBAC), strategi optimasi deployment di shared hosting, dan langkah-langkah pengamanan sistem **JURNALKU**.

---

## 1. Struktur Folder Laravel 12 Kustom

Sistem JURNALKU menerapkan **Service Layer Pattern** untuk memisahkan logika bisnis dari Controller. Berikut adalah struktur folder penting dalam aplikasi:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                  # Login, Logout, Reset Password Controllers
│   │   ├── Admin/                 # Dashboard, Guru, Murid, Perusahaan, Audit Log
│   │   ├── Guru/                  # Dashboard, Review, Monitoring Kunjungan
│   │   ├── Murid/                 # Dashboard, Jurnal, Cetak PDF
│   │   └── ProfileController.php  # Pengelolaan profil bersama
│   ├── Middleware/
│   │   ├── Authenticate.php
│   │   ├── RedirectIfAuthenticated.php
│   │   ├── RoleMiddleware.php    # Middleware kustom untuk verifikasi RBAC
│   │   └── EnsureAccountActive.php # Middleware untuk cek status_akun (aktif/nonaktif)
│   └── Requests/                  # Validasi Form Input (Form Requests)
│       ├── StoreJournalRequest.php
│       ├── UpdateJournalRequest.php
│       ├── StoreMonitoringRequest.php
│       └── UpdateProfileRequest.php
├── Models/
│   ├── User.php
│   ├── Guru.php
│   ├── Murid.php
│   ├── TempatPkl.php
│   ├── Jurnal.php
│   ├── JurnalFoto.php
│   ├── Monitoring.php
│   ├── MonitoringFoto.php
│   ├── Announcement.php
│   ├── AuditLog.php
│   └── LoginHistory.php
├── Observers/
│   ├── JurnalObserver.php         # Menghapus berkas foto fisik saat jurnal didelete
│   └── UserObserver.php           # Log audit otomatis untuk pembuatan/perubahan akun
├── Policies/                      # Laravel Gates/Policies untuk otorisasi record-level
│   ├── JurnalPolicy.php           # Murid hanya bisa edit jurnal miliknya sendiri
│   └── MonitoringPolicy.php
├── Repositories/                  # Abstraksi akses database (jika diperlukan perluasan)
│   └── AuditLogRepository.php     # Penyimpanan append-only untuk audit log
└── Services/                      # Service Layer untuk logika bisnis utama (Kustom)
    ├── JournalService.php         # Logika pembuatan jurnal, kompresi, watermark
    ├── ImageService.php           # Manipulasi gambar (Intervention Image v3)
    ├── ExportService.php          # Manajemen PDF (DomPDF) & Excel (Laravel Excel)
    └── NotificationService.php    # Distribusi Database Notification Laravel
```

---

## 2. Hak Akses Per Role (Matriks RBAC)

Matriks di bawah ini menjelaskan hak akses fungsionalitas untuk setiap peran dalam sistem JURNALKU:

| Fungsionalitas / Fitur | Admin | Guru Pembimbing | Murid |
| :--- | :---: | :---: | :---: |
| **Login & Logout** | Ya | Ya | Ya |
| **Mengelola Profil & Ubah Password** | Ya | Ya | Ya |
| **Mengisi Jurnal Harian (+ Unggah Foto)** | Tidak | Tidak | Ya |
| **Mengubah Jurnal Sendiri (Draf)** | Tidak | Tidak | Ya (Jika belum diapprove) |
| **Mengubah Seluruh Jurnal (Semua Siswa)**| Ya | Ya (Hanya siswa bimbingan) | Tidak |
| **Menyetujui Jurnal (Approval)** | Ya | Ya (Hanya siswa bimbingan) | Tidak |
| **Menghapus Jurnal (Soft Delete)** | Ya | Ya (Hanya siswa bimbingan) | Tidak |
| **Cetak PDF Jurnal Pribadi** | Tidak | Tidak | Ya |
| **Mengelola Master Data Guru & Murid** | Ya | Tidak | Tidak |
| **Mengelola Master Tempat PKL** | Ya | Tidak | Tidak |
| **Mencatat Monitoring Kunjungan** | Tidak | Ya | Tidak |
| **Cetak PDF Monitoring Kunjungan** | Ya | Ya | Tidak |
| **Reset Password Pengguna Lain** | Ya | Tidak | Tidak |
| **Mengaktifkan/Menonaktifkan Akun** | Ya | Tidak | Tidak |
| **Mengelola Pengumuman PKL** | Ya | Tidak | Tidak |
| **Melihat Audit Log & Riwayat Login** | Ya | Tidak | Tidak |

---

## 3. Arsitektur Aplikasi (Pola Desain & SOLID)

Sistem JURNALKU didesain dengan mematuhi prinsip **SOLID** dan pola **Clean Architecture**:

* **Single Responsibility Principle (SRP)**:
  * `ImageService` hanya bertanggung jawab untuk manipulasi gambar (resize, kompresi, konversi WebP, dan watermark).
  * `JournalController` hanya mengontrol aliran request-response, sedangkan pemrosesan logika bisnis didelegasikan ke `JournalService`.
* **Service Layer Pattern**:
  Logika pengunggahan foto jurnal tidak ditulis di Controller, melainkan di `JournalService::storeJournal(array $data)`. Hal ini memudahkan pengujian unit (unit testing) dan menjaga controller tetap bersih (*skinny controller*).
* **Dependency Inversion Principle (DIP)**:
  Controller bergantung pada abstraksi layanan (`Service`) daripada instansiasi langsung class manipulasi gambar pihak ketiga.

---

## 4. Strategi Optimasi Shared Hosting (cPanel)

Shared hosting memiliki keterbatasan CPU, RAM, dan I/O. Strategi optimasi berikut memastikan JURNALKU berjalan mulus tanpa error 508 (Resource Limit Reached) atau 504 (Gateway Timeout):

### 4.1 Manajemen Unggah & Kompresi Gambar Sinkronus
Penggunaan Intervention Image harus dikonfigurasi secara efisien untuk menghindari *out-of-memory*:
1. **Pembersihan Buffer Memori**: Gunakan `gc_collect_cycles()` setelah pemrosesan gambar berukuran besar selesai untuk memaksa PHP melepaskan memori yang tidak terpakai.
2. **Stream Processing**: Mengalirkan data gambar langsung ke penyimpanan lokal (disk storage) menggunakan stream buffer alih-alih memuat seluruh byte gambar ke RAM.
3. **Resizing Awal**: Lakukan resize ukuran piksel (lebar maks 1600px) terlebih dahulu sebelum menerapkan kompresi kualitas 75% dan penulisan watermark teks, guna mengurangi overhead RAM.

### 4.2 Optimasi Query Database (MySQL)
1. **Eager Loading**: Selalu gunakan eager loading (`with(['murid.user', 'murid.tempatPkl'])`) untuk memotong masalah $N+1$ query pada rendering tabel jurnal berskala besar.
2. **Pagination**: Batasi jumlah baris per halaman (maksimal 15–20 baris per halaman) menggunakan pagination bawaan Eloquent (`paginate()`).
3. **Select Columns**: Hindari `SELECT *`. Selalu definisikan kolom yang dibutuhkan (contoh: `Murid::select('id', 'nis', 'user_id')->...`) terutama pada query relasi yang berat.

### 4.3 Caching Bawaan Laravel
Gunakan perintah optimasi Laravel berikut saat deploy aplikasi ke cPanel:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
*Catatan: Driver cache disetel ke `file` karena shared hosting umumnya tidak memiliki Redis/Memcached.*

---

## 5. Strategi Keamanan Aplikasi

Keamanan data jurnal dan integritas audit log adalah hal vital dalam sistem JURNALKU.

### 5.1 Proteksi Terhadap Kerentanan Umum
* **SQL Injection (SQLi)**: Semua interaksi basis data menggunakan Eloquent ORM atau Query Builder dengan parameter binding (PDO) untuk mencegah penyisipan query SQL berbahaya.
* **Cross-Site Scripting (XSS)**: Gunakan sintaksis Blade kurung kurawal ganda `{{ $data }}` yang otomatis meloloskan (escape) karakter HTML. Input teks berupa deskripsi jurnal disanitasi menggunakan library html-purifier jika mengandung tag HTML yang diperbolehkan.
* **Cross-Site Request Forgery (CSRF)**: Semua formulir pengiriman data POST/PUT/DELETE wajib menyertakan direktif `@csrf`.

### 5.2 Pengamanan Unggah Berkas (Secure File Upload)
1. **Validasi Tipe Berkas**: Validasi ketat ekstensi berkas di sisi server menggunakan Laravel Form Request (hanya menerima `image/jpeg`, `image/png`, `image/webp`).
2. **Pengacakan Nama Berkas (Obfuscation)**: Semua nama file gambar yang diunggah diubah menjadi hash unik (UUID atau md5 timestamp) untuk mencegah *directory traversal* dan *file poisoning*.
3. **Non-executable Directory**: Foto disimpan di dalam folder `/storage/app/public/jurnals/` yang dikonfigurasi melalui `.htaccess` agar tidak dapat mengeksekusi file PHP atau skrip CGI:
   ```apache
   # .htaccess di dalam folder unggahan foto
   Options -ExecCGI -Indexes
   RemoveHandler .php .phtml .php3 .php4 .php5 .php7 .php8 .phps
   RemoveType .php .phtml .php3 .php4 .php5 .php7 .php8 .phps
   <FilesMatch "\.(php|phtml|php3|php4|php5|php7|php8|phps|pl|py|jsp|asp|sh|cgi)$">
       Order Deny,Allow
       Deny from all
   </FilesMatch>
   ```

### 5.3 Keamanan Login & Mencegah Double Submission
* **Session Security**: Session disetel menggunakan cookie dengan atribut `HttpOnly`, `Secure` (wajib HTTPS), dan `SameSite=Lax`.
* **Login Rate Limiting**: Batasi percobaan login maksimal 5 kali per menit per alamat IP menggunakan middleware `ThrottleRequests` bawaan Laravel untuk mencegah serangan *brute force*.
* **Double Submission Protection**: Tombol submit pada UI/UX dinonaktifkan (disabled state) menggunakan Alpine.js begitu formulir dikirim, untuk mencegah pengisian entri jurnal ganda saat koneksi lambat.
* **Audit Log Immutability**: Struktur tabel `audit_logs` dirancang tanpa fitur modifikasi (tidak menyediakan rute update/delete pada aplikasi), hanya diisi melalui event listener aplikasi.
