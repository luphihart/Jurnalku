<?php

namespace App\Exports;

use App\Models\Murid;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MuridsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
     * Ambil koleksi data murid.
     */
    public function collection()
    {
        return Murid::with(['user', 'guru.user', 'tempatPkl'])->get();
    }

    /**
     * Tajuk kolom Excel.
     */
    public function headings(): array
    {
        return [
            'ID Murid',
            'NIS',
            'Nama Lengkap',
            'Email',
            'Nomor HP',
            'Kelas',
            'Jurusan',
            'Guru Pembimbing',
            'Tempat PKL',
            'Tanggal Mulai PKL',
            'Tanggal Selesai PKL',
            'Status PKL',
            'Status Akun'
        ];
    }

    /**
     * Pemetaan data baris.
     *
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->nis,
            $row->user->name,
            $row->user->email,
            $row->user->phone ?? '-',
            $row->kelas,
            $row->jurusan,
            $row->guru ? $row->guru->user->name : '-',
            $row->tempatPkl ? $row->tempatPkl->nama_perusahaan : '-',
            $row->tgl_mulai_pkl->format('d-m-Y'),
            $row->tgl_selesai_pkl->format('d-m-Y'),
            strtoupper($row->status_pkl),
            $row->user->is_active ? 'Aktif' : 'Nonaktif',
        ];
    }

    /**
     * Styling header.
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB']
                ]
            ],
        ];
    }
}
