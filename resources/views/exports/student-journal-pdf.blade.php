<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jurnal PKL - {{ $murid->user->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.5;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .document-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 20px;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 6px;
            vertical-align: top;
            font-size: 9.5pt;
        }
        .info-label {
            font-weight: bold;
            color: #475569;
            width: 20%;
        }
        .info-value {
            color: #0f172a;
        }
        .journal-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .journal-table th, .journal-table td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        .journal-table th {
            background-color: #f8fafc;
            font-weight: bold;
            color: #0f172a;
            font-size: 9.5pt;
        }
        .journal-table td {
            font-size: 9pt;
            color: #334155;
        }
        .photo-container {
            margin-top: 8px;
        }
        .photo-thumbnail {
            max-width: 160px;
            max-height: 120px;
            margin-right: 8px;
            margin-bottom: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            display: inline-block;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge-disetujui {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }
        .watermark {
            position: fixed;
            bottom: 15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7.5pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
            line-height: 1.4;
        }
    </style>
</head>
<body>

    <!-- Header Kop Surat Sekolah -->
    <table class="header-table">
        <tr>
            @if(setting('brand_logo') && file_exists(storage_path('app/public/' . setting('brand_logo'))))
                <td style="width: 12%; text-align: left; vertical-align: middle;">
                    <img src="{{ storage_path('app/public/' . setting('brand_logo')) }}" style="max-height: 60px; max-width: 60px;">
                </td>
            @endif
            <td style="text-align: center; vertical-align: middle; padding-left: 10px; padding-right: 10px;">
                <span style="font-size: 11pt; font-weight: bold; color: #475569; text-transform: uppercase; display: block; letter-spacing: 0.5px;">
                    LAPORAN KEGIATAN PRAKTEK KERJA LAPANGAN (PKL)
                </span>
                <span style="font-size: 14pt; font-weight: 800; color: #2563eb; text-transform: uppercase; display: block; letter-spacing: 0.5px; margin-top: 2px;">
                    {{ setting('brand_nama_sekolah', 'JURNALKU') }}
                </span>
                <span style="font-size: 8.5pt; color: #64748b; display: block; margin-top: 4px; line-height: 1.3; font-style: italic;">
                    Alamat: {{ setting('brand_alamat_sekolah', 'Jl. Joyokusumo No.19, Pati') }} 
                    @if(setting('brand_website')) | Web: {{ setting('brand_website') }} @endif
                </span>
            </td>
            @if(setting('brand_logo') && file_exists(storage_path('app/public/' . setting('brand_logo'))))
                <td style="width: 12%;"></td>
            @endif
        </tr>
    </table>

    <div class="document-title">Laporan Jurnal Kegiatan Murid</div>

    <!-- Informasi Murid & Instansi -->
    <table class="info-table">
        <tr>
            <td class="info-label">Nama Murid</td>
            <td class="info-value">: {{ $murid->user->name }}</td>
            <td class="info-label">Tempat PKL</td>
            <td class="info-value">: {{ $murid->tempatPkl ? $murid->tempatPkl->nama_perusahaan : 'Belum Ditempatkan' }}</td>
        </tr>
        <tr>
            <td class="info-label">NIS / Kelas</td>
            <td class="info-value">: {{ $murid->nis }} / {{ $murid->kelas }}</td>
            <td class="info-label">Alamat PKL</td>
            <td class="info-value">: {{ $murid->tempatPkl ? $murid->tempatPkl->alamat : '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Jurusan</td>
            <td class="info-value">: {{ $murid->jurusan }}</td>
            <td class="info-label">Pembimbing PKL</td>
            <td class="info-value">: {{ $murid->tempatPkl ? $murid->tempatPkl->nama_pembimbing : '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Guru Pembimbing</td>
            <td class="info-value">: {{ $murid->guru ? $murid->guru->user->name : 'Belum Ditentukan' }}</td>
            <td class="info-label">Periode PKL</td>
            <td class="info-value">: 
                {{ $murid->tgl_mulai_pkl ? $murid->tgl_mulai_pkl->format('d M Y') : '-' }} s/d 
                {{ $murid->tgl_selesai_pkl ? $murid->tgl_selesai_pkl->format('d M Y') : '-' }}
            </td>
        </tr>
    </table>

    <!-- Tabel Jurnal Harian -->
    <table class="journal-table">
        <thead>
            <tr>
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 12%;">Waktu</th>
                <th style="width: 45%;">Deskripsi Kegiatan</th>
                <th style="width: 18%;">Kendala & Solusi</th>
                <th style="width: 12%; text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jurnals as $jurnal)
                <tr>
                    <td><strong>{{ $jurnal->tanggal_kegiatan->format('d/m/Y') }}</strong></td>
                    <td>{{ substr($jurnal->jam_mulai, 0, 5) }} - {{ substr($jurnal->jam_selesai, 0, 5) }}</td>
                    <td>
                        <div style="white-space: pre-wrap; word-break: break-all;">{{ $jurnal->deskripsi_kegiatan }}</div>
                        
                        <!-- Tampilkan foto dokumentasi jika ada -->
                        @if($jurnal->fotos->count() > 0)
                            <div class="photo-container">
                                <span style="font-size: 7.5pt; font-weight: bold; color: #475569; display:block; margin-bottom:4px;">Dokumentasi Foto:</span>
                                @foreach($jurnal->fotos as $foto)
                                    @if(file_exists(storage_path('app/public/' . $foto->path)))
                                        <img src="{{ storage_path('app/public/' . $foto->path) }}" class="photo-thumbnail" alt="Foto Jurnal">
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>{{ $jurnal->kendala ?: '-' }}</td>
                    <td style="text-align: center;">
                        <span class="badge badge-{{ $jurnal->status_jurnal }}">
                            {{ $jurnal->status_jurnal === 'disetujui' ? 'Disetujui' : 'Menunggu' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">Belum ada entri jurnal kegiatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Watermark Dinamis JURNALKU -->
    <div class="watermark">
        Dokumen ini dibuat otomatis oleh Sistem Jurnal {{ setting('brand_nama_sekolah', 'JURNALKU') }}. Dicetak pada {{ now()->format('d F Y H:i') }} WIB
        <br>
        {{ setting('brand_teks_footer', '© 2026 JURNALKU') }}
    </div>

</body>
</html>
