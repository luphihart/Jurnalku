# JURNALKU - Arsitektur & Desain Basis Data (Database & Data Architecture)

Dokumen ini mendefinisikan cetak biru basis data MySQL 8+, diagram hubungan entitas (ERD), skema relasional, indeks, dan batasan integritas untuk aplikasi **JURNALKU**.

---

## 1. Entity-Relationship Diagram (ERD)

Diagram di bawah ini menggambarkan entitas, atribut kunci, dan kardinalitas relasi antar tabel pada sistem JURNALKU:

```mermaid
erDiagram
    users ||--o| gurus : "has profile"
    users ||--o| murids : "has profile"
    users ||--o{ audit_logs : "triggers"
    users ||--o{ login_histories : "has"
    
    gurus ||--o{ murids : "advises"
    gurus ||--o{ monitorings : "conducts"
    
    tempat_pkls ||--o{ murids : "hosts"
    tempat_pkls ||--o{ monitorings : "visited"
    
    murids ||--o{ jurnals : "logs"
    murids ||--o{ monitoring_murids : "visited_in"
    
    jurnals ||--o{ jurnal_fotos : "has"
    
    monitorings ||--o{ monitoring_fotos : "has"
    monitorings ||--o{ monitoring_murids : "has"

    users {
        bigint id PK
        string name
        string email UK
        string phone
        string avatar
        string password
        enum role
        boolean is_active
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    gurus {
        bigint id PK
        bigint user_id FK
        string nip UK
        timestamp created_at
        timestamp updated_at
    }

    tempat_pkls {
        bigint id PK
        string nama_perusahaan
        string bidang_usaha
        text alamat
        string nama_pembimbing
        string nomor_hp_pembimbing
        timestamp created_at
        timestamp updated_at
    }

    murids {
        bigint id PK
        bigint user_id FK
        string nis UK
        string kelas
        string jurusan
        bigint guru_id FK
        bigint tempat_pkl_id FK
        date tgl_mulai_pkl
        date tgl_selesai_pkl
        enum status_pkl
        timestamp created_at
        timestamp updated_at
    }

    jurnals {
        bigint id PK
        bigint murid_id FK
        date tanggal_kegiatan
        time jam_mulai
        time jam_selesai
        text deskripsi_kegiatan
        text kendala
        enum status_jurnal
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    jurnal_fotos {
        bigint id PK
        bigint jurnal_id FK
        string path
        timestamp created_at
        timestamp updated_at
    }

    monitorings {
        bigint id PK
        bigint guru_id FK
        bigint tempat_pkl_id FK
        date tanggal_kunjungan
        text catatan_monitoring
        timestamp created_at
        timestamp updated_at
    }

    monitoring_fotos {
        bigint id PK
        bigint monitoring_id FK
        string path
        timestamp created_at
        timestamp updated_at
    }

    monitoring_murids {
        bigint id PK
        bigint monitoring_id FK
        bigint murid_id FK
        timestamp created_at
        timestamp updated_at
    }

    announcements {
        bigint id PK
        string title
        text content
        enum target_role
        string target_kelas
        datetime published_at
        timestamp created_at
        timestamp updated_at
    }

    audit_logs {
        bigint id PK
        bigint user_id FK
        string role
        string aktivitas
        string ip_address
        string user_agent
        string os
        string browser
        json payload
        timestamp created_at
    }

    login_histories {
        bigint id PK
        bigint user_id FK
        datetime login_at
        datetime logout_at
        string ip_address
        string user_agent
        string os
        string browser
    }
```

---

## 2. Struktur Database Detail (Kamus Data)

Setiap tabel dioptimalkan untuk mesin penyimpanan **InnoDB** pada **MySQL 8+**.

### 2.1 Tabel: `users`
Menyimpan kredensial login dan profil dasar untuk semua pengguna (Admin, Guru, Murid).

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `name` | varchar(255) | No | - | Nama Lengkap |
| `email` | varchar(255) | No | - | Email (Kredensial Login - Unique) |
| `phone` | varchar(20) | Yes | NULL | Nomor HP aktif |
| `avatar` | varchar(255) | Yes | NULL | Path file foto profil |
| `password` | varchar(255) | No | - | Password terenkripsi (bcrypt) |
| `role` | enum('admin','guru','murid') | No | - | Role pengguna untuk RBAC |
| `is_active` | boolean | No | 1 (true) | Status akun (1: Aktif, 0: Nonaktif) |
| `email_verified_at`| timestamp | Yes | NULL | Waktu verifikasi email |
| `remember_token` | varchar(100) | Yes | NULL | Token Laravel "Remember Me" |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.2 Tabel: `gurus`
Menyimpan data spesifik guru pembimbing yang berelasi dengan tabel `users`.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `user_id` | bigint unsigned | No | - | Foreign Key ke `users.id` |
| `nip` | varchar(30) | No | - | Nomor Induk Pegawai (Unique) |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.3 Tabel: `tempat_pkls`
Menyimpan data tempat industri/perusahaan pelaksanaan PKL murid.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `nama_perusahaan` | varchar(255) | No | - | Nama Perusahaan/Instansi |
| `bidang_usaha` | varchar(100) | No | - | Bidang Usaha Perusahaan |
| `alamat` | text | No | - | Alamat Lengkap Perusahaan |
| `nama_pembimbing` | varchar(100) | No | - | Nama Pembimbing Lapangan/Industri |
| `nomor_hp_pembimbing`| varchar(20) | No | - | No HP Pembimbing Industri |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.4 Tabel: `murids`
Menyimpan data murid PKL, berelasi dengan guru pembimbing dan tempat PKL.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `user_id` | bigint unsigned | No | - | Foreign Key ke `users.id` |
| `nis` | varchar(30) | No | - | Nomor Induk Siswa (Unique) |
| `kelas` | varchar(50) | No | - | Nama Kelas (misal: XII RPL 1) |
| `jurusan` | varchar(100) | No | - | Nama Jurusan (Kompetensi Keahlian) |
| `guru_id` | bigint unsigned | Yes | NULL | Foreign Key ke `gurus.id` (Pembimbing) |
| `tempat_pkl_id` | bigint unsigned | Yes | NULL | Foreign Key ke `tempat_pkls.id` |
| `tgl_mulai_pkl` | date | No | - | Tanggal Mulai PKL |
| `tgl_selesai_pkl` | date | No | - | Tanggal Selesai PKL |
| `status_pkl` | enum('belum','aktif','selesai')| No| 'belum'| Status Pelaksanaan PKL murid |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.5 Tabel: `jurnals`
Menyimpan catatan jurnal kegiatan harian murid PKL.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `murid_id` | bigint unsigned | No | - | Foreign Key ke `murids.id` |
| `tanggal_kegiatan` | date | No | - | Tanggal Kegiatan Dilaksanakan |
| `jam_mulai` | time | No | - | Jam Mulai Kegiatan |
| `jam_selesai` | time | No | - | Jam Selesai Kegiatan |
| `deskripsi_kegiatan`| text | No | - | Penjelasan Aktivitas Murid |
| `kendala` | text | Yes | NULL | Kendala yang Dihadapi (Opsional) |
| `status_jurnal` | enum('menunggu','disetujui')| No| 'menunggu'| Status Validasi Jurnal |
| `deleted_at` | timestamp | Yes | NULL | Soft Delete Timestamp |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.6 Tabel: `jurnal_fotos`
Menyimpan foto dokumentasi yang terkait dengan jurnal kegiatan (1-5 foto per jurnal).

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `jurnal_id` | bigint unsigned | No | - | Foreign Key ke `jurnals.id` |
| `path` | varchar(255) | No | - | Path berkas foto yang tersimpan di storage |
| `created_at` | timestamp | Yes | NULL | Waktu unggah |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.7 Tabel: `monitorings`
Menyimpan catatan hasil monitoring kunjungan guru pembimbing ke tempat PKL.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `guru_id` | bigint unsigned | No | - | Foreign Key ke `gurus.id` (Guru Kunjung) |
| `tempat_pkl_id` | bigint unsigned | No | - | Foreign Key ke `tempat_pkls.id` |
| `tanggal_kunjungan` | date | No | - | Tanggal Kunjungan Monitoring |
| `catatan_monitoring`| text | No | - | Hasil Peninjauan & Catatan Guru |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.8 Tabel: `monitoring_fotos`
Menyimpan foto dokumentasi kunjungan monitoring guru.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `monitoring_id` | bigint unsigned | No | - | Foreign Key ke `monitorings.id` |
| `path` | varchar(255) | No | - | Path berkas foto dokumentasi |
| `created_at` | timestamp | Yes | NULL | Waktu unggah |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.9 Tabel: `monitoring_murids`
Menghubungkan kunjungan monitoring dengan murid-murid yang dikunjungi saat itu.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `monitoring_id` | bigint unsigned | No | - | Foreign Key ke `monitorings.id` |
| `murid_id` | bigint unsigned | No | - | Foreign Key ke `murids.id` |
| `created_at` | timestamp | Yes | NULL | Waktu relasi |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.10 Tabel: `announcements`
Menyimpan data pengumuman PKL yang diterbitkan oleh Admin.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `title` | varchar(255) | No | - | Judul Pengumuman |
| `content` | text | No | - | Isi Pengumuman |
| `target_role` | enum('semua','guru','murid')| No| 'semua'| Kategori Target Pengguna |
| `target_kelas` | varchar(50) | Yes | NULL | Target kelas spesifik murid (opsional) |
| `published_at` | datetime | No | - | Tanggal publikasi aktif |
| `created_at` | timestamp | Yes | NULL | Waktu pembuatan |
| `updated_at` | timestamp | Yes | NULL | Waktu pembaruan |

### 2.11 Tabel: `audit_logs`
Menyimpan riwayat seluruh aktivitas penting dalam sistem (Append-only).

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `user_id` | bigint unsigned | Yes | NULL | Foreign Key ke `users.id` (Aktor) |
| `role` | varchar(50) | No | - | Menyimpan Role Aktor saat melakukan aksi |
| `aktivitas` | varchar(255) | No | - | Deskripsi Aksi (contoh: "Mengubah Jurnal Murid ID: 21") |
| `ip_address` | varchar(45) | No | - | IP Address Aktor |
| `user_agent` | varchar(255) | No | - | Raw User Agent String |
| `os` | varchar(50) | No | - | Sistem Operasi terdeteksi |
| `browser` | varchar(50) | No | - | Browser terdeteksi |
| `payload` | json | Yes | NULL | Menyimpan payload perubahan data (sebelum/sesudah) |
| `created_at` | timestamp | Yes | NULL | Waktu logging aksi |

### 2.12 Tabel: `login_histories`
Menyimpan riwayat masuk dan keluar pengguna dalam sistem.

| Nama Field | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `id` | bigint unsigned | No | Autoincrement | Primary Key |
| `user_id` | bigint unsigned | No | - | Foreign Key ke `users.id` |
| `login_at` | datetime | No | - | Waktu login pengguna |
| `logout_at` | datetime | Yes | NULL | Waktu logout pengguna |
| `ip_address` | varchar(45) | No | - | IP Address pengguna |
| `user_agent` | varchar(255) | No | - | Raw User Agent String |
| `os` | varchar(50) | No | - | Sistem Operasi pengguna |
| `browser` | varchar(50) | No | - | Browser pengguna |

---

## 3. Strategi Indeks Database (Database Indexes)

Untuk menjamin performa pencarian cepat dan global search tetap responsif (dibawah 1.5 detik) meskipun di shared hosting dengan 1.000 pengguna aktif:

1. **`users(email)`**: Unique Index bawaan. Digunakan untuk proses otentikasi login.
2. **`gurus(nip)`**: Unique Index. Digunakan untuk validasi pendaftaran dan input guru pembimbing.
3. **`murids(nis)`**: Unique Index. Digunakan untuk validasi pendaftaran dan pencarian murid berdasarkan nomor induk.
4. **`jurnals(murid_id, tanggal_kegiatan)`**: Compound Index. Mempercepat rendering riwayat jurnal berdasarkan siswa dan pengurutan tanggal harian.
5. **`jurnals(status_jurnal)`**: Single-column Index. Mempercepat filtering jurnal yang belum diapprove untuk dashboard Guru & Admin.
6. **`jurnals(deleted_at)`**: Single-column Index. Digunakan secara internal oleh Laravel Soft Deletes untuk mengabaikan baris terhapus dalam query standard.
7. **`audit_logs(created_at)`**: Single-column Index. Mempercepat query tampilan log audit paling baru (sorting DESC).
8. **`announcements(published_at, target_role)`**: Compound Index. Mempercepat filtering pengumuman aktif berdasarkan target pengguna.

---

## 4. Foreign Key & Referensial Integrasi (Referential Integrity)

Semua Foreign Key (FK) dikonfigurasi untuk mencegah inkonsistensi data (orphan data) menggunakan aturan di bawah:

* **Tabel `gurus`**:
  * `user_id` -> `users(id)`: **ON DELETE CASCADE** / **ON UPDATE CASCADE** (Jika user utama dihapus, data profil guru terhapus secara otomatis).
* **Tabel `murids`**:
  * `user_id` -> `users(id)`: **ON DELETE CASCADE** / **ON UPDATE CASCADE**.
  * `guru_id` -> `gurus(id)`: **ON DELETE SET NULL** (Jika guru pembimbing keluar dari sekolah/dihapus, murid tidak ikut terhapus, melainkan status bimbingannya bernilai NULL sampai ditugaskan pembimbing baru).
  * `tempat_pkl_id` -> `tempat_pkls(id)`: **ON DELETE SET NULL** (Jika data perusahaan dihapus, tempat PKL siswa bernilai NULL untuk ditugaskan ulang).
* **Tabel `jurnals`**:
  * `murid_id` -> `murids(id)`: **ON DELETE CASCADE** (Jika murid dihapus dari sistem, semua riwayat jurnalnya ikut terhapus).
* **Tabel `jurnal_fotos`**:
  * `jurnal_id` -> `jurnals(id)`: **ON DELETE CASCADE** (Jika jurnal dihapus, riwayat fotonya terhapus secara otomatis. Berkas fisik foto di penyimpanan lokal akan dihapus melalui Model Event Laravel).
* **Tabel `monitorings`**:
  * `guru_id` -> `gurus(id)`: **ON DELETE CASCADE**.
  * `tempat_pkl_id` -> `tempat_pkls(id)`: **ON DELETE CASCADE**.
* **Tabel `monitoring_murids`**:
  * `monitoring_id` -> `monitorings(id)`: **ON DELETE CASCADE**.
  * `murid_id` -> `murids(id)`: **ON DELETE CASCADE**.
