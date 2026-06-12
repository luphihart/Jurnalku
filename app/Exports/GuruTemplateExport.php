<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GuruTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize
{
    /**
     * Set judul sheet.
     */
    public function title(): string
    {
        return 'Template Import Guru';
    }

    /**
     * Set header kolom.
     */
    public function headings(): array
    {
        return [
            'nip',
            'nama',
            'email',
            'nomor_hp'
        ];
    }

    /**
     * Menyediakan data contoh.
     */
    public function array(): array
    {
        return [
            [
                '197805122005011002',
                'Budi Santoso, S.Pd.',
                'budi.santoso@sekolah.sch.id',
                '081234567890'
            ],
            [
                '198509202010122003',
                'Siti Rahma, M.Kom.',
                'siti.rahma@sekolah.sch.id',
                '085678901234'
            ]
        ];
    }
}
