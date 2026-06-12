<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Monitoring PKL - {{ $monitoring->tempatPkl->nama_perusahaan }}</title>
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
            padding: 6px 10px;
            vertical-align: top;
            border: 1px solid #cbd5e1;
            font-size: 9.5pt;
        }
        .info-table th {
            padding: 8px 10px;
            background-color: #f8fafc;
            font-weight: bold;
            color: #0f172a;
            text-align: left;
            border: 1px solid #cbd5e1;
            width: 30%;
            font-size: 9.5pt;
        }
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 20px;
            margin-bottom: 10px;
            border-left: 4px solid #2563eb;
            padding-left: 8px;
        }
        .list-students {
            margin: 0;
            padding-left: 20px;
            font-size: 9.5pt;
        }
        .list-students li {
            margin-bottom: 5px;
        }
        .notes-box {
            border: 1px solid #cbd5e1;
            padding: 12px;
            background-color: #f8fafc;
            border-radius: 6px;
            min-height: 100px;
            white-space: pre-wrap;
            font-size: 9.5pt;
            color: #1e293b;
            line-height: 1.5;
        }
        .photo-gallery {
            margin-top: 10px;
            width: 100%;
        }
        .photo-wrapper {
            display: inline-block;
            width: 48%;
            margin-right: 2%;
            margin-bottom: 15px;
            vertical-align: top;
        }
        .photo-img {
            width: 100%;
            height: auto;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .photo-caption {
            font-size: 7.5pt;
            color: #64748b;
            text-align: center;
            margin-top: 4px;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding-top: 10px;
            font-size: 9.5pt;
        }
        .signature-space {
            height: 60px;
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
                    LAPORAN MONITORING KUNJUNGAN PKL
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

    <div class="document-title">Laporan Monitoring Kunjungan PKL</div>

    <!-- Tabel Informasi Utama Kunjungan -->
    <table class="info-table">
        <tr>
            <th>Nama Perusahaan / Instansi</th>
            <td><strong>{{ $monitoring->tempatPkl->nama_perusahaan }}</strong></td>
        </tr>
        <tr>
            <th>Bidang Usaha</th>
            <td>{{ $monitoring->tempatPkl->bidang_usaha }}</td>
        </tr>
        <tr>
            <th>Alamat Perusahaan</th>
            <td>{{ $monitoring->tempatPkl->alamat }}</td>
        </tr>
        <tr>
            <th>Pembimbing Lapangan (DU/DI)</th>
            <td>{{ $monitoring->tempatPkl->nama_pembimbing }} ({{ $monitoring->tempatPkl->nomor_hp_pembimbing }})</td>
        </tr>
        <tr>
            <th>Guru Pembimbing Sekolah</th>
            <td>{{ $monitoring->guru->user->name }} (NIP: {{ $monitoring->guru->nip }})</td>
        </tr>
        <tr>
            <th>Tanggal Kunjungan</th>
            <td><strong>{{ $monitoring->tanggal_kunjungan->translatedFormat('d F Y') }}</strong></td>
        </tr>
    </table>

    <!-- Murid yang Dikunjungi -->
    <div class="section-title">Murid yang Dikunjungi</div>
    <ol class="list-students">
        @foreach($monitoring->monitoringMurids as $mm)
            <li>
                <strong>{{ $mm->murid->user->name }}</strong> (NIS: {{ $mm->murid->nis }})
                - Kelas {{ $mm->murid->kelas }} {{ $mm->murid->jurusan }}
            </li>
        @endforeach
    </ol>

    <!-- Catatan Temuan Monitoring -->
    <div class="section-title">Hasil Monitoring / Catatan Temuan</div>
    <div class="notes-box">{{ $monitoring->catatan_monitoring }}</div>

    <!-- Dokumentasi Foto Kunjungan -->
    @if($monitoring->fotos->count() > 0)
        <div style="page-break-before: auto; margin-top: 25px;">
            <div class="section-title">Dokumentasi Kunjungan</div>
            <div class="photo-gallery">
                @foreach($monitoring->fotos as $index => $foto)
                    @if(file_exists(storage_path('app/public/' . $foto->path)))
                        <div class="photo-wrapper">
                            <img src="{{ storage_path('app/public/' . $foto->path) }}" class="photo-img" alt="Foto Dokumentasi">
                            <div class="photo-caption">Gambar {{ $index + 1 }}: Dokumentasi Kunjungan Monitoring</div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <!-- Lembar Tanda Tangan -->
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong style="color: #0f172a;">Pembimbing Lapangan DU/DI</strong>
                <div class="signature-space"></div>
                ___________________________<br>
                Nama: {{ $monitoring->tempatPkl->nama_pembimbing }}
            </td>
            <td>
                Yang Melaporkan,<br>
                <strong style="color: #0f172a;">Guru Pembimbing Sekolah</strong>
                <div class="signature-space"></div>
                ___________________________<br>
                Nama: {{ $monitoring->guru->user->name }}<br>
                NIP: {{ $monitoring->guru->nip }}
            </td>
        </tr>
    </table>

    <!-- Watermark Dinamis JURNALKU -->
    <div class="watermark">
        Laporan ini dibuat otomatis oleh Sistem Jurnal {{ setting('brand_nama_sekolah', 'JURNALKU') }} pada {{ now()->format('d F Y H:i') }} WIB
        <br>
        {{ setting('brand_teks_footer', '© 2026 JURNALKU') }}
    </div>

</body>
</html>
