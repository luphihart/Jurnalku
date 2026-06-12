# 🚀 Panduan Deployment & Instalasi Aplikasi JURNALKU

Panduan ini berisi langkah-langkah lengkap untuk memasang aplikasi **JURNALKU** di lingkungan lokal (pengembangan) maupun di server web hosting produksi (cPanel / Shared Hosting).

---

## 💻 Bagian 1: Instalasi di Lingkungan Lokal (Localhost)

### 📋 Prasyarat Sistem
* **PHP**: Versi `8.2` atau lebih tinggi
* **Database**: MySQL `5.7+` atau MariaDB `10.3+`
* **Composer**: Pengelola Dependensi PHP
* **Node.js & NPM**: Versi LTS terbaru (untuk kompilasi aset Frontend/Vite)
* **Web Server**: Apache / Nginx (XAMPP, Laragon, Herd, atau sejenisnya)

### 🛠️ Langkah-Langkah Instalasi Lokal

1. **Salin Kode Sumber**:
   Pastikan Anda menempatkan file proyek di direktori web server Anda (misalnya `C:\xampp\htdocs\Jurnal` atau direktori `www` Laragon).

2. **Konfigurasi Environment (`.env`)**:
   Salin berkas `.env.example` menjadi `.env` di root direktori proyek Anda:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` yang baru dibuat dan sesuaikan konfigurasi database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jurnalku_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Instal Dependensi PHP (Composer)**:
   Jalankan perintah berikut di terminal/command prompt pada direktori proyek:
   ```bash
   composer install
   ```

4. **Generate Application Key**:
   Jalankan perintah untuk membuat key enkripsi aplikasi Laravel:
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi & Seeder Database**:
   Buat database kosong bernama `jurnalku_db` di phpMyAdmin/MySQL Anda, kemudian jalankan migrasi berikut untuk membuat tabel dan mengisi data awal (mock data):
   ```bash
   php artisan migrate --seed
   ```

6. **Instal & Kompilasi Dependensi Frontend**:
   Instal paket Node.js dan lakukan build aset Tailwind & Alpine.js menggunakan Vite:
   ```bash
   npm install
   npm run build
   ```
   *(Untuk pengembangan lokal yang reaktif, Anda dapat menjalankan `npm run dev`)*.

7. **Buat Symbolic Link Storage**:
   Hubungkan folder penyimpanan file privat ke folder publik agar file dokumentasi foto yang diunggah dapat diakses di browser:
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Aplikasi kini dapat diakses di browser melalui alamat `http://127.0.0.1:8000`.

---

## ☁️ Bagian 2: Pemasangan di Web Hosting (cPanel / Shared Hosting)

### 📋 Spesifikasi Web Hosting yang Direkomendasikan
Untuk performa aplikasi yang optimal (terutama saat rendering laporan DomPDF dan pemrosesan gambar), pastikan paket hosting Anda memenuhi spesifikasi berikut:

* **Sistem Operasi**: Berbasis Linux (CloudLinux) sangat disarankan.
* **Versi PHP**: **Wajib PHP 8.2 atau PHP 8.3**.
* **Ekstensi PHP yang Wajib Diaktifkan**:
  * `bcmath`
  * `ctype`
  * `fileinfo` (Wajib untuk validasi format foto)
  * `gd` atau `imagick` (Wajib untuk kompresi/proses foto dokumentasi)
  * `json`
  * `mbstring`
  * `openssl`
  * `pdo_mysql`
  * `tokenizer`
  * `xml`
  * `zip`
* **Server Database**: MySQL `5.7+` atau MariaDB `10.3+`.
* **Kapasitas RAM Minimum**: **512 MB** (Direkomendasikan **1 GB** ke atas untuk penanganan rendering DomPDF A4 Landscape berkapasitas banyak murid).
* **Fitur cPanel Penting**: File Manager, MySQL Database Wizard, Select PHP Version / MultiPHP Manager, Let's Encrypt SSL / AutoSSL, Terminal (Opsional namun sangat disarankan).

---

### 🛠️ Langkah-Langkah Deployment ke cPanel (Metode Folder Aman / Sub-Folder)
Untuk alasan keamanan Laravel, struktur aplikasi sebaiknya dipisah agar berkas sensitif (`.env`, `app/`, `config/`) terletak di luar direktori publik (`public_html`).

#### Langkah 1: Persiapan Upload File
1. Kompres seluruh file proyek Anda menjadi berkas `.zip`.
   > [!IMPORTANT]
   > Jangan sertakan folder `node_modules` dan folder `vendor` ke dalam file `.zip` agar ukuran file tidak terlalu besar. Dependensi vendor dapat diunduh ulang di server hosting atau dikirim secara terpisah.

#### Langkah 2: Unggah ke File Manager cPanel
1. Masuk ke **cPanel** Anda, buka **File Manager**.
2. Unggah berkas `.zip` proyek ke direktori **root akun** Anda (misalnya `/home/username/`, bukan di dalam `public_html`).
3. Ekstrak berkas `.zip` tersebut di sana. Sekarang Anda memiliki folder proyek baru, misalnya `/home/username/jurnalku`.

#### Langkah 3: Konfigurasi Folder Publik (`public_html`)
1. Masuk ke folder `/home/username/jurnalku/public`.
2. Pindahkan **seluruh isi** folder `public` tersebut (termasuk berkas `.htaccess` dan `index.php`) ke direktori `/home/username/public_html` (atau direktori subdomain Anda).
3. Buka file `/home/username/public_html/index.php` menggunakan editor bawaan File Manager cPanel.
4. Sesuaikan path bootstrap dan autoload pada file tersebut agar mengarah ke folder proyek utama di luar `public_html`:
   * **Cari baris berikut (sekitar baris 47):**
     ```php
     require __DIR__.'/../vendor/autoload.php';
     ```
     **Ubah menjadi:**
     ```php
     require __DIR__.'/../jurnalku/vendor/autoload.php';
     ```
   * **Cari baris berikut (sekitar baris 61):**
     ```php
     $app = require_once __DIR__.'/../bootstrap/app.php';
     ```
     **Ubah menjadi:**
     ```php
     $app = require_once __DIR__.'/../jurnalku/bootstrap/app.php';
     ```
5. Simpan berkas `index.php`.

#### Langkah 4: Konfigurasi Database & Environment
1. Di cPanel, buka **MySQL Database Wizard**.
2. Buat database baru, buat user database baru, dan hubungkan keduanya dengan memberikan hak akses penuh (**All Privileges**). Catat nama database, user, dan passwordnya.
3. Kembali ke File Manager, masuk ke direktori `/home/username/jurnalku`.
4. Edit berkas `.env` dan masukkan informasi database yang baru dibuat:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://nama-domain-anda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=nama_user_database
   DB_PASSWORD=password_database_anda
   ```
5. Simpan berkas `.env`.

#### Langkah 5: Instalasi Vendor PHP (Jika tidak disertakan di zip)
Jika Anda memiliki fitur **Terminal** aktif di cPanel:
1. Buka **Terminal** cPanel.
2. Arahkan ke direktori proyek:
   ```bash
   cd ~/jurnalku
   ```
3. Jalankan instalasi composer untuk produksi:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. Jalankan migrasi database:
   ```bash
   php artisan migrate --seed
   ```

*Jika cPanel tidak memiliki fitur Terminal:*
1. Jalankan `composer install` secara lokal terlebih dahulu.
2. Sertakan folder `vendor` hasil instalasi lokal ke dalam berkas `.zip` sebelum diunggah ke cPanel.
3. Untuk menjalankan migrasi database tanpa terminal, Anda dapat menambahkan rute sementara di `/home/username/jurnalku/routes/web.php`:
   ```php
   Route::get('/run-migration', function() {
       \Illuminate\Support\Facades\Artisan::call('migrate:fresh --seed');
       return 'Migrasi berhasil dijalankan!';
   });
   ```
   Akses `https://nama-domain-anda.com/run-migration` sekali di browser Anda, kemudian hapus kembali rute tersebut demi alasan keamanan.

#### Langkah 6: Pembuatan Symbolic Link (storage:link) di cPanel
Symbolic link wajib dibuat agar gambar di `/home/username/jurnalku/storage/app/public` dapat terhubung ke `/home/username/public_html/storage`.

*Jika Terminal Aktif:*
```bash
ln -s /home/username/jurnalku/storage/app/public /home/username/public_html/storage
```

*Jika Terminal Mati:*
1. Buat berkas baru bernama `symlink.php` di dalam direktori `/home/username/public_html`.
2. Tulis kode berikut di dalam file tersebut:
   ```php
   <?php
   symlink('/home/username/jurnalku/storage/app/public', '/home/username/public_html/storage');
   echo "Symbolic link berhasil dibuat!";
   ```
3. Akses berkas tersebut melalui browser: `https://nama-domain-anda.com/symlink.php`.
4. Setelah muncul pesan berhasil, segera **Hapus berkas `symlink.php`** dari File Manager Anda.

---

## 🌐 Bagian 3: Menautkan ke Domain / Subdomain

Jika Anda ingin mengarahkan subdomain sekolah (contoh: `jurnalku.smkn2pati.sch.id`) ke aplikasi ini:

1. Masuk ke **cPanel**, lalu cari dan buka menu **Domains**.
2. Klik tombol **Create A New Domain**.
3. Masukkan nama domain atau subdomain Anda (misalnya `jurnalku.smkn2pati.sch.id`).
4. Pastikan opsi **Share document root** tidak dicentang agar Anda bisa menentukan root direktori secara spesifik.
5. Pada kolom **Document Root**, masukkan path direktori tempat Anda memindahkan isi file public Laravel tadi (misalnya `public_html` atau `public_html/jurnalku-subdomain`).
6. Klik **Submit**.
7. Jika domain dibeli dari registrar lain, pastikan Anda telah mengonfigurasi **DNS A Record** di panel domain Anda untuk mengarah ke IP Server Hosting cPanel Anda.

---

## 🔒 Bagian 4: Mengaktifkan HTTPS (SSL) & Keamanan

### Langkah 1: Instalasi Sertifikat SSL di cPanel
1. Pada dashboard **cPanel**, buka menu **SSL/TLS Status**.
2. Centang domain/subdomain yang baru saja Anda buat.
3. Klik tombol **Run AutoSSL** di bagian atas.
4. AutoSSL akan mendaftarkan sertifikat SSL gratis dari *cPanel (powered by Sectigo)* atau *Let's Encrypt*. Proses ini memakan waktu 2 hingga 10 menit.
5. Refresh halaman. Setelah berhasil, ikon gembok hijau akan muncul di sebelah nama domain Anda.

### Langkah 2: Memaksa Penggunaan HTTPS (Forced HTTPS)
Agar aplikasi selalu berjalan di protokol aman HTTPS:
1. Buka berkas `/home/username/jurnalku/app/Providers/AppServiceProvider.php`.
2. Tambahkan class `URL` di bagian atas file:
   ```php
   use Illuminate\Support\Facades\URL;
   ```
3. Pada method `boot()`, tambahkan baris kode berikut agar memaksa skema HTTPS saat berada di lingkungan produksi:
   ```php
   public function boot(): void
   {
       if (config('app.env') === 'production') {
           URL::forceScheme('https');
       }
   }
   ```
4. Simpan file tersebut. Kini, seluruh aset, routing, dan link di dalam aplikasi secara otomatis akan dipaksa berjalan di protokol **HTTPS** yang aman.
