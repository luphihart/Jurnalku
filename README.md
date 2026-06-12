# 📘 JURNALKU
### Sistem Informasi & Manajemen Jurnal Harian Praktik Kerja Lapangan (PKL) SMK

**JURNALKU** adalah aplikasi berbasis web yang dirancang khusus untuk mempermudah pencatatan, pemantauan, dan pelaporan jurnal harian siswa SMK yang sedang melaksanakan Praktik Kerja Lapangan (PKL). Aplikasi ini menghubungkan secara terpadu tiga aktor utama: **Siswa (Murid)**, **Guru Pembimbing**, dan **Administrator Sekolah**.

Dengan antarmuka premium berbasis **Forced Dark Mode** dan tata letak Bento Grid yang modern, aplikasi ini menawarkan pengalaman pengguna yang dinamis, responsif, dan elegan.

---

## 🛠️ Informasi Versi & Arsitektur

* **Versi Aplikasi**: `v1.2.0 (Stable)`
* **Pola Arsitektur**: **Model-View-Controller (MVC)**
* **Teknologi Utama**:
  * **Backend Framework**: [Laravel 12.x](https://laravel.com) (PHP 8.2+)
  * **Database**: MySQL 5.7+ / MariaDB 10.3+
  * **Frontend Engine**: [Tailwind CSS v3/v4](https://tailwindcss.com) (Untuk visual styling & estetika premium)
  * **Reactivity & Interactivity**: [Alpine.js](https://alpinejs.dev) (Untuk modal, dropdown, dan reactive states)
  * **Asset Bundler**: [Vite](https://vite.dev)
  * **Cetak Laporan**: [DomPDF](https://github.com/dompdf/dompdf) (Bypass symlink untuk rendering gambar lokal yang cepat)

---

## ✨ Fitur Utama Aplikasi

### 👨‍🎓 1. Portal Siswa (Murid PKL)
* **Dashboard Bento Grid**: Informasi instan penempatan industri (DU/DI), guru pembimbing, dan ringkasan jurnal.
* **Jurnal Harian**: Pengisian detail aktivitas harian (tanggal, waktu mulai-selesai, deskripsi pekerjaan, kendala, dan unggah foto dokumentasi hingga 5 foto).
* **Alur Perbaikan Jurnal**: Menerima permintaan revisi dari Guru Pembimbing, melakukan pengeditan langsung, dan mengirim ulang (status otomatis kembali ke *Menunggu Review*).
* **Export PDF Mandiri**: Cetak riwayat jurnal pribadi lengkap dengan kop resmi sekolah dan lampiran gambar dokumentasi.

### 👩‍🏫 2. Portal Guru Pembimbing
* **Persetujuan Jurnal Instan**: Meninjau feed jurnal masuk dari siswa bimbingan secara real-time dan melakukan approval satu-klik.
* **Modul Minta Revisi**: Menandai jurnal yang salah agar dikoreksi siswa kembali dengan status *Perlu Revisi*.
* **Manajemen Monitoring PKL**: Pencatatan kunjungan industri lengkap dengan deskripsi temuan, foto kunjungan, dan tanda tangan digital perwakilan industri.
* **Ekspor Laporan Resmi**: Ekspor rekapitulasi keaktifan bimbingan (PDF/Excel) dan cetak lembar monitoring cetak A4 Portrait resmi.

### 🔑 3. Portal Administrator Sekolah
* **Analisis & Statistik Dashboard**: Grafik penempatan siswa dan statistik lengkap keaktifan.
* **Manajemen Master Data**: CRUD & Impor/Ekspor Excel berkecepatan tinggi untuk data Guru Pembimbing dan Siswa PKL.
* **Plotting Penempatan**: Pemetaan bulk atau satuan siswa ke industri mitra dan guru pembimbing dengan visualisasi canggih.
* **Unified Audit Log**: Pemantauan aktivitas admin dan riwayat login sistem secara terpusat dalam satu halaman bertab.
* **Identitas & Branding Sekolah**: Mengunggah logo sekolah, mengubah nama sekolah, alamat, website, dan teks copyright footer secara dinamis.

---

## 📜 Riwayat Perubahan (Changelog)

### [v1.0.0] - Awal Pengembangan
* Inisialisasi basis data relasional untuk `users`, `gurus`, `murids`, `tempat_pkls`, `jurnals`, `jurnal_fotos`, `monitorings`, dan `audit_logs`.
* Implementasi sistem login multi-role (Admin, Guru, Murid) berbasis Laravel Breeze.
* Pembuatan menu CRUD dasar untuk Admin (Master Guru, Master Murid, Tempat PKL).

### [v1.0.5] - Optimasi Kinerja Impor Excel
* **Perbaikan Masalah File Picker Hang**: Mengoptimasikan pemanggilan file explorer saat upload/import data murid/guru dengan menghapus event handling Alpine.js/Vite yang tidak efisien saat render elemen file upload.

### [v1.1.0] - Pembaharuan Plotting PKL & Layout Bento
* **Desain UI Bento Grid**: Desain ulang UI dashboard utama dan alur penempatan siswa PKL.
* **Peningkatan Logika Plotting**: Siswa yang telah dipetakan otomatis disembunyikan dari dropdown/list pencarian plotting baru untuk menghindari duplikasi input.
* Penyeragaman ukuran dan jenis font di seluruh tabel sistem agar tampak serasi dan profesional.

### [v1.1.5] - Penyatuan Log, PDF Ekspor & Bugfix Jurnal
* **Penyatuan Log Aktivitas**: Menggabungkan riwayat login user dan log audit sistem ke dalam satu dashboard bertab `/admin/logs` berbasis Alpine.js.
* **Branding Dinamis**: Penambahan menu pengaturan sekolah di database untuk Nama Sekolah, Logo, Alamat, Website, dan Copyright Footer.
* **Perbaikan Bug 403 Murid**: Mengoreksi Route Model Binding pada `JournalController.php` (penyesuaian parameter variabel dari `$jurnal` ke `$journal` agar cocok dengan rute resource Laravel).
* **Ekspor Cetak PDF**: Implementasi DomPDF pada ekspor laporan monitoring guru dan rekap jurnal siswa.

### [v1.1.8] - Perbaikan Gambar Rusak & Kop Surat Resmi PDF
* **Penyelesaian Masalah Gambar Rusak (Broken Images)**:
  * Memperbaiki penyimpanan path foto ke folder publik disk (`storage/app/public/jurnals`).
  * Re-link symbolic link secara absolut pada OS Windows agar gambar dapat diakses secara publik.
  * bypass symlink untuk DomPDF dengan memuat berkas foto langsung menggunakan fungsi `storage_path('app/public/' . $path)` untuk mencegah kegagalan pembacaan gambar oleh engine PDF.
* **Kop Surat Dinamis**: Penambahan Kop Surat Resmi Sekolah di bagian atas cetak PDF lengkap dengan Logo, Nama, Alamat, dan Website Sekolah.

### [v1.2.0] - Keterbacaan Font, Lokasi Footer, dan Fitur Revisi Jurnal (Stabil - Terbaru)
* **Keterbacaan Warna Font Input**: Mengatasi teks input gelap yang sulit dibaca pada form pengaturan branding dengan menetapkan style CSS dark-theme secara eksplisit (`text-white bg-slate-950/45 border-slate-850 placeholder-slate-500`).
* **Relokasi Footer**: Menghapus footer copyright dari sidebar dan menempatkannya secara elegan di bagian kanan bawah konten utama serta di bawah card halaman login/guest.
* **Tombol Minta Revisi**: Penambahan tombol **Minta Revisi Jurnal** pada panel guru. Jurnal yang diminta revisi akan berubah status menjadi *Perlu Revisi* (rose badge) dan tombol **Ubah** di sisi murid akan terbuka kembali.
* **Status Reset Otomatis**: Ketika murid selesai memperbarui jurnal yang bertanda *Perlu Revisi*, status jurnal akan otomatis kembali ke *Menunggu Review* agar guru dapat melakukan peninjauan ulang.
* **Perapian Tata Letak Aksi Guru**: Menata kembali tombol tindakan di detail review guru agar memprioritaskan tombol keputusan evaluasi di bagian atas, tombol utilitas cetak di tengah, dan tombol hapus di paling bawah.
