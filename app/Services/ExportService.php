<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\Monitoring;
use App\Models\Murid;
use App\Exports\GuruStudentsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportService
{
    /**
     * Mengekspor laporan jurnal murid dalam format PDF.
     *
     * @param Murid $murid
     * @return \Illuminate\Http\Response
     */
    public function exportStudentJournalPdf(Murid $murid)
    {
        $murid->load(['user', 'tempatPkl', 'guru.user', 'jurnals' => function ($query) {
            $query->orderBy('tanggal_kegiatan', 'asc')->with('fotos');
        }]);

        // Rendering PDF menggunakan view exports/student-journal-pdf.blade.php
        $pdf = Pdf::loadView('exports.student-journal-pdf', [
            'murid' => $murid,
            'jurnals' => $murid->jurnals,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('JURNAL_PKL_' . $murid->nis . '_' . str_replace(' ', '_', strtoupper($murid->user->name)) . '.pdf');
    }

    /**
     * Mengekspor laporan statistik guru pembimbing dalam format PDF.
     *
     * @param Guru $guru
     * @return \Illuminate\Http\Response
     */
    public function exportAdvisorReportPdf(Guru $guru)
    {
        $guru->load(['user', 'murids' => function ($query) {
            $query->with(['user', 'tempatPkl', 'jurnals']);
        }]);

        $pdf = Pdf::loadView('exports.guru-report-pdf', [
            'guru' => $guru,
            'murids' => $guru->murids,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('LAPORAN_BIMBINGAN_' . $guru->nip . '.pdf');
    }

    /**
     * Mengekspor laporan statistik guru pembimbing dalam format Excel.
     *
     * @param Guru $guru
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportAdvisorReportExcel(Guru $guru)
    {
        return Excel::download(new GuruStudentsExport($guru), 'LAPORAN_BIMBINGAN_' . $guru->nip . '.xlsx');
    }

    /**
     * Mengekspor laporan monitoring kunjungan dalam format PDF.
     *
     * @param Monitoring $monitoring
     * @return \Illuminate\Http\Response
     */
    public function exportMonitoringPdf(Monitoring $monitoring)
    {
        $monitoring->load(['guru.user', 'tempatPkl', 'fotos', 'monitoringMurids.murid.user']);

        $pdf = Pdf::loadView('exports.monitoring-pdf', [
            'monitoring' => $monitoring,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('MONITORING_PKL_' . $monitoring->tanggal_kunjungan->format('Ymd') . '_' . $monitoring->id . '.pdf');
    }
}
