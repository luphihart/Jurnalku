<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruStudentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected Guru $guru;

    public function __construct(Guru $guru)
    {
        $this->guru = $guru;
    }

    /**
     * Mengambil koleksi data murid bimbingan.
     */
    public function collection()
    {
        return $this->guru->murids()->with(['user', 'tempatPkl', 'jurnals'])->get();
    }

    /**
     * Tajuk (Header) kolom Excel.
     */
    public function headings(): array
    {
        return [
            'NIP Pembimbing',
            'Nama Pembimbing',
            'NIS Murid',
            'Nama Murid',
            'Kelas',
            'Jurusan',
            'Tempat PKL',
            'Total Jurnal',
            'Jurnal Disetujui',
            'Jurnal Menunggu Review'
        ];
    }

    /**
     * Pemetaan data per baris.
     *
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        $totalJurnal = $row->jurnals->count();
        $disetujui = $row->jurnals->where('status_jurnal', 'disetujui')->count();
        $menunggu = $row->jurnals->where('status_jurnal', 'menunggu')->count();

        return [
            $this->guru->nip,
            $this->guru->user->name,
            $row->nis,
            $row->user->name,
            $row->kelas,
            $row->jurusan,
            $row->tempatPkl ? $row->tempatPkl->nama_perusahaan : 'Belum Ditugaskan',
            $totalJurnal,
            $disetujui,
            $menunggu
        ];
    }

    /**
     * Memberikan styling header Excel.
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB'] // Primary Blue header
                ]
            ],
        ];
    }
}
