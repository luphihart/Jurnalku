<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MuridTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    /**
     * Set judul sheet.
     */
    public function title(): string
    {
        return 'Template Import Murid';
    }

    /**
     * Set header kolom.
     */
    public function headings(): array
    {
        return [
            'nis',
            'nama',
            'email',
            'nomor_hp',
            'kelas',
            'jurusan',
            'tanggal_mulai_pkl',
            'tanggal_selesai_pkl'
        ];
    }

    /**
     * Menyediakan data contoh.
     */
    public function array(): array
    {
        return [
            [
                '222310101',
                'Ahmad Dani',
                'ahmad.dani@student.sch.id',
                '089912345678',
                'XII RPL 1',
                'Rekayasa Perangkat Lunak',
                '2026-07-01',
                '2026-12-31'
            ],
            [
                '222310102',
                'Lia Lestari',
                'lia.lestari@student.sch.id',
                '089987654321',
                'XII RPL 2',
                'Rekayasa Perangkat Lunak',
                '2026-07-01',
                '2026-12-31'
            ]
        ];
    }
}
