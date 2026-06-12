# JURNALKU - Strategi Produk & Alur Pengguna (Product Strategy & User Flow)

Dokumen ini berisi analisis kebutuhan sistem, Product Requirement Document (PRD), sitemap aplikasi, alur pengguna (user flow), alur bisnis (business flow), dan diagram use case untuk sistem **JURNALKU**.

---

## 1. Analisis Kebutuhan Sistem Lengkap

### 1.1 Deskripsi Umum
JURNALKU adalah platform manajemen jurnal kegiatan Praktik Kerja Lapangan (PKL) berbasis web untuk sekolah menengah kejuruan (SMK). Sistem ini memfasilitasi pencatatan aktivitas harian siswa, pemantauan oleh guru pembimbing, dan administrasi data master oleh staf tata usaha/admin sekolah. Sistem dirancang untuk menggantikan jurnal cetak konvensional yang rentan rusak, hilang, dan sulit dipantau secara real-time.

### 1.2 Lingkungan Operasional & Batasan Infrastruktur
1. **Hosting**: Shared Hosting (cPanel) dengan keterbatasan CPU/RAM standar (misal: limit memori PHP 128MB–256MB, max execution time 30s–60s).
2. **Server-Side**: PHP 8.2+ dengan framework Laravel 12.
3. **Database**: MySQL 8.0+.
4. **Tanpa VPS/Daemon**: Tidak bergantung pada Redis, queue worker persisten (seperti Horizon), atau container Docker.
5. **Skalabilitas**: Mampu melayani 100 hingga 1.000 murid aktif per periode PKL secara responsif dan aman.

### 1.3 Kebutuhan Fungsional (Functional Requirements)
Sistem membagi hak akses ke dalam 3 role: **Admin**, **Guru Pembimbing**, dan **Murid**.

#### A. Kebutuhan Murid
* **F-M-01**: Mengisi jurnal kegiatan harian (Tanggal, Jam Mulai, Jam Selesai, Deskripsi, Kendala, dan 1–5 Foto Kegiatan).
* **F-M-02**: Mengubah draf jurnal sebelum statusnya disetujui (Approved) oleh Guru/Admin.
* **F-M-03**: Melihat riwayat jurnal harian beserta status peninjauan (Menunggu Review / Disetujui).
* **F-M-04**: Melihat pengumuman sekolah terkait PKL secara langsung pada dashboard.
* **F-M-05**: Mengelola profil pribadi (Nama Lengkap, Email, No. HP, Foto Profil) dan mengubah password secara mandiri.
* **F-M-06**: Melihat riwayat aktivitas pribadi (Audit Log aktivitas mandiri).
* **F-M-07**: Mengunduh dan mencetak laporan jurnal pribadi dalam format PDF.
* **F-M-08**: Menerima notifikasi internal saat jurnal disetujui atau ada pengumuman baru.

#### B. Kebutuhan Guru Pembimbing
* **F-G-01**: Memantau daftar murid bimbingan yang ditugaskan kepadanya.
* **F-G-02**: Meninjau dan menyetujui (Approve) jurnal harian murid bimbingan.
* **F-G-03**: Mengubah isi jurnal murid jika terdapat kesalahan informasi.
* **F-G-04**: Menghapus jurnal yang salah atau melanggar aturan (Soft Delete dengan riwayat penghapusan).
* **F-G-05**: Mencatat laporan monitoring kunjungan ke industri (Tanggal, Tempat PKL, Murid Dikunjungi, Catatan, Foto Dokumentasi).
* **F-G-06**: Mengunduh laporan bimbingan (statistik & status jurnal siswa) dalam format PDF/Excel.
* **F-G-07**: Mengunduh laporan monitoring kunjungan dalam format PDF.
* **F-G-08**: Mengelola profil pribadi dan mengubah password secara mandiri.
* **F-G-09**: Menerima notifikasi internal ketika murid mengunggah jurnal baru atau terdapat monitoring baru.

#### C. Kebutuhan Admin
* **F-A-01**: Mengelola data guru pembimbing (CRUD, Import/Export Excel).
* **F-A-02**: Mengelola data murid (CRUD, Import/Export Excel, penugasan ke Guru & Tempat PKL).
* **F-A-03**: Mengelola data tempat PKL/Perusahaan (CRUD).
* **F-A-04**: Mengelola seluruh jurnal murid (melihat, menyetujui, mengedit, menghapus secara soft-delete).
* **F-A-05**: Mengelola pengumuman PKL (CRUD dengan filter target penerima: semua, kelas tertentu, guru tertentu).
* **F-A-06**: Mereset password murid dan guru pembimbing (metode auto-generate atau input manual) serta mengaktifkan/menonaktifkan akun pengguna.
* **F-A-07**: Memantau audit log sistem secara lengkap (siapa, melakukan apa, kapan, menggunakan perangkat apa, IP address).
* **F-A-08**: Melihat riwayat login pengguna secara detail.
* **F-A-09**: Mengunduh laporan komprehensif (jurnal murid, monitoring guru, dan statistik PKL).

### 1.4 Kebutuhan Non-Fungsional (Non-Functional Requirements)
* **N-01: Performance**: Halaman dashboard memuat data kurang dari 1.5 detik pada koneksi mobile 4G. Penggunaan query caching atau eager loading untuk mencegah N+1 query.
* **N-02: Security**: Enkripsi password menggunakan bcrypt. Pencegahan serangan SQL Injection, Cross-Site Scripting (XSS), dan CSRF menggunakan fitur bawaan Laravel. File upload divalidasi ketat (tipe mime, ukuran maksimum 5MB per file).
* **N-03: Reliability**: Jurnal harian yang dihapus menggunakan mekanisme *Soft Deletes* agar data dapat dipulihkan jika terjadi kesalahan penghapusan. Audit log tidak dapat diubah oleh peran apa pun (read-only bagi Admin).
* **N-04: Usability**: Desain antarmuka responsif (*mobile-first*) dengan struktur Bento Grid, tipografi Inter yang terbaca jelas, dan navigasi yang minimalis agar mudah diakses oleh murid menggunakan smartphone spek rendah.

---

## 2. Product Requirement Document (PRD)

| Parameter | Spesifikasi |
| :--- | :--- |
| **Nama Produk** | JURNALKU |
| **Tagline** | Catat. Pantau. Berkembang. |
| **Versi** | 1.0.0-RC |
| **Target Rilis** | Periode PKL Tahun Ajaran Baru |
| **Dokumen Status** | Approved for Implementation |

### 2.1 Tujuan Produk
Membangun platform jurnal digital PKL yang ringan, modern, dan andal untuk mendokumentasikan kegiatan siswa di industri, meminimalkan administrasi manual guru, dan memberikan transparansi penuh kepada manajemen sekolah dengan efisiensi tinggi pada infrastruktur hemat biaya (shared hosting).

### 2.2 Batasan Ruang Lingkup (Scope & Exclusions)
Untuk menjaga fokus aplikasi agar ringan dan mudah dideploy di shared hosting, fitur-fitur berikut **DITIADAKAN**:
* **Tidak Ada** Fitur AI (asisten penulis jurnal otomatis).
* **Tidak Ada** Face Recognition / Deteksi Wajah.
* **Tidak Ada** GPS Tracking / Geolocation Absensi.
* **Tidak Ada** Modul Penilaian Teknis / Penilaian Industri.
* **Tidak Ada** Fitur Multi-Sekolah (Aplikasi eksklusif untuk satu domain sekolah).
* **Tidak Ada** Tanda Tangan Digital (E-Signature).
* **Tidak Ada** Ruang Obrolan / Chat Internal (Komunikasi dialihkan ke WhatsApp).
* **Tidak Ada** Unggah Video (Unggahan dibatasi hanya foto kegiatan berformat JPG/PNG/WEBP).

---

## 3. Sitemap Aplikasi

Berikut adalah peta struktur halaman aplikasi JURNALKU berdasarkan role pengguna:

```
PENGUNJUNG UMUM
└── /login (Halaman Masuk)
└── /forgot-password (Lupa Password)
└── /reset-password (Atur Ulang Password)

MURID (AUTHENTICATED)
├── /murid/dashboard (Ringkasan statistik jurnal, status, pengumuman terbaru)
├── /murid/jurnal (Daftar & pencarian jurnal pribadi)
│   ├── /create (Tambah jurnal baru + upload foto)
│   ├── /{id}/edit (Ubah jurnal sebelum diapprove)
│   └── /{id} (Detail jurnal)
├── /murid/laporan (Unduh laporan jurnal pribadi format PDF)
├── /murid/pengumuman (Daftar seluruh pengumuman aktif)
├── /murid/profil (Edit profil, nomor HP, email, foto profil)
├── /murid/ubah-password (Formulir ganti password mandiri)
└── /murid/riwayat-aktivitas (Log aktivitas murid bersangkutan)

GURU PEMBIMBING (AUTHENTICATED)
├── /guru/dashboard (Murid bimbingan, jurnal masuk hari ini, monitoring terbaru)
├── /guru/murid (Daftar murid bimbingan & riwayat aktivitas mereka)
│   └── /{id}/jurnal (Melihat seluruh jurnal murid bimbingan tertentu)
├── /guru/review-jurnal (Daftar jurnal menunggu review & proses persetujuan/edit/hapus)
├── /guru/monitoring (CRUD Catatan Monitoring Kunjungan)
│   ├── /create (Tambah kunjungan baru + upload foto dokumentasi)
│   ├── /{id}/edit (Ubah catatan kunjungan)
│   └── /print/{id} (Cetak PDF Kunjungan)
├── /guru/laporan (Unduh laporan statistik & status jurnal murid bimbingan format PDF/Excel)
├── /guru/profil (Edit profil)
└── /guru/ubah-password (Form ganti password)

ADMIN (AUTHENTICATED)
├── /admin/dashboard (Statistik global murid, guru, tempat PKL, statistik jurnal bulanan)
├── /admin/guru (CRUD data guru, import/export Excel)
├── /admin/murid (CRUD data murid, import/export Excel, assignment guru & tempat PKL)
├── /admin/tempat-pkl (CRUD data perusahaan tempat PKL)
├── /admin/jurnal (Melihat seluruh jurnal, edit, hapus, & persetujuan global)
├── /admin/pengumuman (CRUD pengumuman PKL)
├── /admin/monitoring (Melihat & mencetak semua laporan monitoring kunjungan guru)
├── /admin/reset-password (Mengelola reset password pengguna & aktivasi/nonaktifkan akun)
├── /admin/audit-log (Memantau log aktivitas sistem lengkap)
├── /admin/riwayat-login (Melihat log login & logout semua pengguna)
├── /admin/laporan (Akses download seluruh laporan PKL sekolah)
├── /admin/profil (Edit profil admin)
└── /admin/ubah-password (Form ganti password admin)
```

---

## 4. User Flow

### 4.1 Alur Murid: Pengisian & Pencetakan Laporan Jurnal
```mermaid
graph TD
    A([Mulai]) --> B[Akses Halaman Login]
    B --> C{Login Berhasil?}
    C -- Tidak --> B
    C -- Ya --> D[Dashboard Murid]
    D --> E[Pilih Menu Jurnal]
    E --> F[Klik Tambah Jurnal]
    F --> G[Isi Form & Unggah Foto 1-5]
    G --> H{Sistem Proses Unggah}
    H --> I[Resize ke 1600px + Kompresi 75% + Watermark Kanan Bawah + Simpan WebP]
    I --> J[Jurnal Tersimpan: Status 'Menunggu Review']
    J --> K[Notifikasi Masuk ke Guru Pembimbing]
    J --> L[Menunggu Persetujuan Guru/Admin]
    L --> M{Disetujui?}
    M -- Ya --> N[Status Berubah Jadi 'Disetujui']
    M -- Tidak/Dihapus --> O[Jurnal Di-Soft Delete / Diberi Catatan Perbaikan]
    N --> P[Murid Klik Cetak Laporan Pribadi]
    P --> Q[Sistem Menghasilkan PDF Laporan Jurnal & Foto]
    Q --> R([Selesai])
```

### 4.2 Alur Guru: Review Jurnal & Input Monitoring Kunjungan
```mermaid
graph TD
    A([Mulai]) --> B[Login Guru Pembimbing]
    B --> C[Dashboard Guru]
    C --> D[Pilih Menu Review Jurnal]
    D --> E[Tampilkan Daftar Jurnal 'Menunggu Review']
    E --> F{Pemeriksaan Jurnal}
    F -- Sesuai --> G[Klik Setujui Jurnal]
    G --> H[Status Jurnal: 'Disetujui']
    H --> I[Kirim Notifikasi ke Murid]
    F -- Salah / Melanggar --> J[Klik Edit Jurnal / Klik Hapus Jurnal]
    J --> K[Input Alasan & Lakukan Aksi]
    K --> L[Sistem Menyimpan ke Audit Log & Melakukan Soft Delete]
    C --> M[Pilih Menu Monitoring Kunjungan]
    M --> N[Klik Tambah Monitoring]
    N --> O[Isi Form Kunjungan & Unggah Dokumentasi]
    O --> P[Simpan & Cetak Laporan Monitoring PDF]
    P --> Q([Selesai])
```

---

## 5. Business Flow

### 5.1 Siklus Hidup Jurnal PKL (Journal Lifecycle)
Proses bisnis utama dari pencatatan harian murid hingga pelaporan akhir PKL:

```mermaid
stateDiagram-v2
    [*] --> Draft_Waiting : Murid Membuat Jurnal Baru
    Draft_Waiting --> Approved : Guru / Admin Klik Setujui (Approve)
    Draft_Waiting --> Edited : Guru/Admin/Murid Mengubah Data Jurnal
    Edited --> Draft_Waiting : Simpan Perubahan (Kembali ke Menunggu Review)
    Draft_Waiting --> SoftDeleted : Guru/Admin Klik Hapus (Salah Input)
    Approved --> SoftDeleted : Guru/Admin Klik Hapus (Pembatalan/Sanksi)
    Approved --> PDF_Report : Jurnal Masuk ke Laporan Bulanan & Cetak Akhir
    SoftDeleted --> [*] : Data Diarsipkan di Database (Tidak Tampil di User)
```

---

## 6. Use Case Diagram

Diagram Use Case di bawah ini menggambarkan interaksi antara Admin, Guru, Murid, dan fungsionalitas sistem JURNALKU secara menyeluruh:

```mermaid
leftToRightDirection
rect purple
  node "Sistem JURNALKU" as System
end

actor "Murid" as Student
actor "Guru Pembimbing" as Teacher
actor "Admin" as Administrator

Student --> System
Teacher --> System
Administrator --> System

rectangle "Sistem JURNALKU" {
  usecase "Login & Kelola Profil" as UC_Auth
  usecase "Mengisi Jurnal Harian (+ Foto)" as UC_FillJournal
  usecase "Edit Jurnal Pribadi (Draft)" as UC_EditDraft
  usecase "Cetak Laporan Jurnal (PDF)" as UC_PrintReport
  usecase "Menerima Notifikasi Sistem" as UC_Notification
  
  usecase "Review & Setujui Jurnal" as UC_ReviewJournal
  usecase "Edit & Soft-Delete Jurnal" as UC_ManageJournal
  usecase "Catat Monitoring Kunjungan (+ Cetak PDF)" as UC_Monitoring
  usecase "Lihat Murid Bimbingan & Aktivitas" as UC_ViewStudent
  
  usecase "Kelola Data Master (Guru, Murid, Tempat PKL)" as UC_MasterData
  usecase "Reset Password & Status Akun" as UC_ResetPassword
  usecase "Kelola Pengumuman PKL" as UC_Announcement
  usecase "Lihat Audit Log & Riwayat Login" as UC_AuditLog
}

%% Relasi Aktor ke Use Cases
Student --> UC_Auth
Student --> UC_FillJournal
Student --> UC_EditDraft
Student --> UC_PrintReport
Student --> UC_Notification

Teacher --> UC_Auth
Teacher --> UC_ReviewJournal
Teacher --> UC_ManageJournal
Teacher --> UC_Monitoring
Teacher --> UC_ViewStudent
Teacher --> UC_Notification

Administrator --> UC_Auth
Administrator --> UC_MasterData
Administrator --> UC_ResetPassword
Administrator --> UC_Announcement
Administrator --> UC_AuditLog
Administrator --> UC_ReviewJournal
Administrator --> UC_ManageJournal
Administrator --> UC_PrintReport
```
