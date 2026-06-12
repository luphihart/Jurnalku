<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GurusExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
     * Ambil koleksi data guru.
     */
    public function collection()
    {
        return Guru::with('user')->get();
    }

    /**
     * Tajuk kolom Excel.
     */
    public function headings(): array
    {
        return [
            'ID Guru',
            'NIP',
            'Nama Lengkap',
            'Email',
            'Nomor HP',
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
            $row->nip,
            $row->user->name,
            $row->user->email,
            $row->user->phone ?? '-',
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
