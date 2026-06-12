# JURNALKU - Antarmuka Pengguna & Wireframe (UI/UX & Wireframes)

Dokumen ini merancang konsep tata letak Bento Grid, sistem desain visual (warna, tipografi Inter, mode terang/gelap), tata letak watermark sederhana, serta rancangan wireframe halaman utama untuk aplikasi **JURNALKU**.

---

## 1. Sistem Desain (Design System)

Sistem antarmuka JURNALKU dirancang dengan konsep modern, minimalis, dan berorientasi *mobile-first*, terinspirasi dari antarmuka Notion dan Linear.

### 1.1 Palet Warna (Color Palette)
Kami menggunakan palet warna yang harmonis berbasis HSL untuk memastikan konsistensi kontras dalam mode terang (Light Mode) dan mode gelap (Dark Mode):

* **Warna Utama (Primary Blue)**:
  * Brand/Aksen: `#2563EB` (Blue 600) / HSL `221, 83%, 53%`
  * Hover: `#1D4ED8` (Blue 700)
  * Soft BG: `#EFF6FF` (Blue 50)
* **Warna Sekunder (Success Emerald)**:
  * Status Disetujui/Aktif: `#10B981` (Emerald 500) / HSL `160, 84%, 39%`
  * Soft BG: `#ECFDF5` (Emerald 50)
* **Warna Netral (Slate)**:
  * Background Terang: `#F8FAFC` (Slate 50)
  * Border Terang: `#E2E8F0` (Slate 200)
  * Teks Utama Terang: `#0F172A` (Slate 900)
  * Background Gelap: `#0B0F19` (Sleek Dark Slate)
  * Border Gelap: `#1E293B` (Slate 800)
  * Teks Utama Gelap: `#F8FAFC` (Slate 50)

### 1.2 Tipografi (Typography)
* **Font Utama**: **Inter** (Google Fonts). Dipilih karena sangat bersih, terbaca jelas pada layar ponsel kecil, dan memberikan kesan modern SaaS.
* **Import CSS**:
  ```css
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
  body {
      font-family: 'Inter', sans-serif;
  }
  ```

---

## 2. Tata Letak Bento Grid (Dashboard Bento Layout)

Dashboard utama murid dan guru disusun menggunakan konsep **Bento Grid** untuk menyajikan data statistik secara visual dan terorganisir.

### 2.1 Konseptual Bento Grid (Desktop 3-Kolom)
```
+--------------------------------------------------+-----------------------------------+
| CARD A (Lebar: 2 Kolom, Tinggi: 2 Baris)         | CARD D (Lebar: 1 Kolom, 2 Baris)  |
|                                                  |                                   |
| Ringkasan Status Jurnal                          | Pengumuman PKL Terbaru            |
| (Menunggu vs Disetujui - Visual Chart/List)      | (Daftar scrollable dengan badge)   |
|                                                  |                                   |
+------------------------+-------------------------+                                   |
| CARD B (1 Kol, 1 Baris)| CARD C (1 Kol, 1 Baris) |                                   |
|                        |                         |                                   |
| Total Jurnal Diisi     | Jurnal Menunggu Review  |                                   |
+------------------------+-------------------------+-----------------------------------+
| CARD E (Lebar: 3 Kolom, Tinggi: 1 Baris)                                             |
| Informasi Tempat PKL & Pembimbing Lapangan (Quick Info)                              |
+--------------------------------------------------------------------------------------+
```

### 2.2 Kode Grid Tailwind CSS (Responsive Bento Grid)
```html
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <!-- Card A: Ringkasan Status (Col span 2, Row span 2) -->
  <div class="md:col-span-2 md:row-span-2 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
    <!-- Konten Card A -->
  </div>

  <!-- Card D: Pengumuman (Col span 1, Row span 2) -->
  <div class="md:col-span-1 md:row-span-2 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
    <!-- Konten Card D -->
  </div>

  <!-- Card B: Total Jurnal -->
  <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
    <!-- Konten Card B -->
  </div>

  <!-- Card C: Jurnal Menunggu -->
  <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
    <!-- Konten Card C -->
  </div>

  <!-- Card E: Tempat PKL (Full Width) -->
  <div class="md:col-span-3 p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
    <!-- Konten Card E -->
  </div>
</div>
```

---

## 3. Konsep Watermark Sederhana (Simple Watermark)

Berdasarkan masukan pengguna, watermark didesain sesederhana mungkin untuk menjaga kebersihan visual dokumentasi foto kegiatan tanpa mengganggu detail penting.

* **Format Teks**: `JURNALKU | {NAMA_MURID} | {TANGGAL_UPLOAD}`
* **Posisi**: Kanan Bawah (Margin: 30px dari kanan dan bawah)
* **Karakteristik Visual**:
  * Font: Inter (menggunakan file font TrueType `Inter-Medium.ttf` yang disimpan lokal).
  * Ukuran: Relatif terhadap lebar gambar (contoh: 1.5% dari lebar gambar, berkisar 16px–24px).
  * Warna: Putih (`#FFFFFF`) dengan tingkat transparansi 50%.
  * Efek Bayangan: Drop-shadow hitam tipis dengan transparansi 30% di belakang teks untuk menjamin keterbacaan teks saat berhadapan dengan latar belakang putih atau terang.

---

## 4. Wireframe Antarmuka Utama

### 4.1 Dashboard Murid (Bento Layout) - Desktop View
```
+--------------------------------------------------------------------------------------+
| [Logo] JURNALKU               | Dashboard   Jurnal   Laporan    |  [Foto] Budi (Murid) |
+--------------------------------------------------------------------------------------+
| Halo, Budi! Semangat PKL Hari Ini.                                                   |
+--------------------------------------------------------+-----------------------------+
| [ CARD A: STATUS JURNAL BULAN JUNI ]                   | [ CARD D: PENGUMUMAN ]      |
| +----------------------------------------------------+ | * Penyerahan Laporan PKL    |
| |  [EMERALD BAR] Disetujui (18 Jurnal)                | |   Batas akhir: 25 Juni      |
| |  [SLATE BAR] Menunggu Review (2 Jurnal)            | |   (Target: Semua Siswa)     |
| +----------------------------------------------------+ |                             |
| | Aktivitas Terbaru:                                 | | * Kunjungan Industri        |
| | - 08 Jun: Mengisi Jurnal Kegiatan (Disetujui)      | |   Rencana monitoring        |
| | - 07 Jun: Mengisi Jurnal Kegiatan (Menunggu)       | |   minggu ini.               |
| +----------------------------------------------------+ | [ Lihat Semua ]             |
+----------------------------+---------------------------+-----------------------------+
| [ CARD B: TOTAL JURNAL ]   | [ CARD C: MENUNGGU ]      | [ CARD E: INFO INDUSTRI ]   |
|            20              |             2             | PT Solusi Teknologi Nusantara|
| Jurnal telah diinput       | Jurnal perlu review       | Pembimbing: Bpk. Adi (Paling|
+----------------------------+---------------------------+-----------------------------+
| Hak Cipta JURNALKU 2026 - Catat. Pantau. Berkembang.                                 |
+--------------------------------------------------------------------------------------+
```

### 4.2 Halaman Input Jurnal Murid - Mobile View
```
+-----------------------------------+
| [=] JURNALKU          [Foto Budi] |
+-----------------------------------+
| < Kembali ke Jurnal               |
|                                   |
| TAMBAH JURNAL HARIAN              |
|                                   |
| Tanggal Kegiatan:                 |
| [ 2026-06-09 ]                    |
|                                   |
| Waktu Kegiatan:                   |
| Mulai: [ 08:00 ] Selesai: [ 16:00]|
|                                   |
| Deskripsi Kegiatan:               |
| [ Melakukan instalasi server php ]|
| [ laravel 12 pada web hosting    ]|
| [ sekolah                        ]|
|                                   |
| Kendala (Opsional):               |
| [ Koneksi internet sempat lambat ]|
|                                   |
| Foto Kegiatan (Maks 5 Foto):      |
| +-------------------------------+ |
| | [Foto 1] [Foto 2] [ + Tambah] | |
| +-------------------------------+ |
| * Maksimal 5 MB per foto (WebP)   |
|                                   |
| [   SIMPAN JURNAL KEGIATAN   ]    |
| (Disabled state saat diklik)      |
+-----------------------------------+
```

### 4.3 Navigasi Sidebar Kolaps (Collapsible Sidebar)
Untuk Guru & Admin, sidebar dapat dikolaps untuk memperluas ruang kerja monitoring atau peninjauan tabel jurnal harian:
* **Expanded**: Lebar `256px` (`w-64`), menampilkan ikon beserta label teks menu.
* **Collapsed**: Lebar `64px` (`w-16`), hanya menampilkan ikon menu untuk memaksimalkan ruang tabel data bento grid pada layar tablet/desktop menengah.
* **Mobile**: Sidebar disembunyikan dan diakses melalui tombol hamburger menu di pojok kiri atas yang membuka drawer slide-out transisi halus Alpine.js.
