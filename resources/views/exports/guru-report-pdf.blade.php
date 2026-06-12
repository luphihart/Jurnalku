<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bimbingan PKL - {{ $guru->user->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 9.5pt;
            line-height: 1.4;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .document-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 15px;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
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
            width: 15%;
        }
        .info-value {
            color: #0f172a;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th, .report-table td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }
        .report-table th {
            background-color: #f8fafc;
            font-weight: bold;
            color: #0f172a;
            font-size: 9pt;
        }
        .report-table td {
            font-size: 8.5pt;
            color: #334155;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge-aktif {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-belum {
            background-color: #f1f5f9;
            color: #475569;
        }
        .badge-selesai {
            background-color: #dbeafe;
            color: #1e40af;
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
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Header Kop Surat Sekolah -->
    <table class="header-table">
        <tr>
            @if(setting('brand_logo') && file_exists(storage_path('app/public/' . setting('brand_logo'))))
                <td style="width: 10%; text-align: left; vertical-align: middle;">
                    <img src="{{ storage_path('app/public/' . setting('brand_logo')) }}" style="max-height: 50px; max-width: 50px;">
                </td>
            @endif
            <td style="text-align: center; vertical-align: middle; padding-left: 10px; padding-right: 10px;">
                <span style="font-size: 10.5pt; font-weight: bold; color: #475569; text-transform: uppercase; display: block; letter-spacing: 0.5px;">
                    REKAPITULASI BIMBINGAN PRAKTEK KERJA LAPANGAN (PKL)
                </span>
                <span style="font-size: 13pt; font-weight: 800; color: #2563eb; text-transform: uppercase; display: block; letter-spacing: 0.5px; margin-top: 2px;">
                    {{ setting('brand_nama_sekolah', 'JURNALKU') }}
                </span>
                <span style="font-size: 8pt; color: #64748b; display: block; margin-top: 3px; line-height: 1.3; font-style: italic;">
                    Alamat: {{ setting('brand_alamat_sekolah', 'Jl. Joyokusumo No.19, Pati') }} 
                    @if(setting('brand_website')) | Web: {{ setting('brand_website') }} @endif
                </span>
            </td>
            @if(setting('brand_logo') && file_exists(storage_path('app/public/' . setting('brand_logo'))))
                <td style="width: 10%;"></td>
            @endif
        </tr>
    </table>

    <div class="document-title">Laporan Rekapitulasi Bimbingan PKL Murid</div>

    <!-- Informasi Guru Pembimbing -->
    <table class="info-table">
        <tr>
            <td class="info-label">Nama Pembimbing</td>
            <td class="info-value">: {{ $guru->user->name }}</td>
            <td class="info-label">NIP</td>
            <td class="info-value">: {{ $guru->nip }}</td>
        </tr>
        <tr>
            <td class="info-label">Total Bimbingan</td>
            <td class="info-value">: {{ $murids->count() }} Murid</td>
            <td class="info-label">Tanggal Cetak</td>
            <td class="info-value">: {{ now()->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <!-- Tabel Rekapitulasi Bimbingan -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">NIS</th>
                <th style="width: 22%;">Nama Murid</th>
                <th style="width: 12%;">Kelas & Jurusan</th>
                <th style="width: 25%;">Tempat PKL</th>
                <th style="width: 10%;" class="text-center">Status PKL</th>
                <th style="width: 7%;" class="text-center">Setuju</th>
                <th style="width: 7%;" class="text-center">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($murids as $index => $murid)
                @php
                    $totalJurnals = $murid->jurnals->count();
                    $disetujuiJurnals = $murid->jurnals->where('status_jurnal', 'disetujui')->count();
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $murid->nis }}</td>
                    <td><strong>{{ $murid->user->name }}</strong></td>
                    <td>{{ $murid->kelas }} <br><span style="font-size: 7.5pt; color:#64748b;">{{ $murid->jurusan }}</span></td>
                    <td>
                        @if($murid->tempatPkl)
                            <strong>{{ $murid->tempatPkl->nama_perusahaan }}</strong>
                            <br><span style="font-size: 7.5pt; color:#64748b;">Pembimbing: {{ $murid->tempatPkl->nama_pembimbing }}</span>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Belum Ditempatkan</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge badge-{{ $murid->status_pkl }}">
                            {{ $murid->status_pkl === 'aktif' ? 'Aktif' : ($murid->status_pkl === 'selesai' ? 'Selesai' : 'Belum') }}
                        </span>
                    </td>
                    <td class="text-center" style="font-weight: bold; color: #059669;">{{ $disetujuiJurnals }}</td>
                    <td class="text-center">{{ $totalJurnals }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #94a3b8; padding: 15px;">Belum ada murid bimbingan yang terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Watermark Dinamis JURNALKU -->
    <div class="watermark">
        Laporan ini dibuat otomatis oleh Sistem Jurnal {{ setting('brand_nama_sekolah', 'JURNALKU') }}. Dicetak pada {{ now()->format('d F Y H:i') }} WIB
        <br>
        {{ setting('brand_teks_footer', '© 2026 JURNALKU') }}
    </div>

</body>
</html>
