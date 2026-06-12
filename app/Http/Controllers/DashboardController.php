<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guru;
use App\Models\Murid;
use App\Models\TempatPkl;
use App\Models\Jurnal;
use App\Models\Monitoring;
use App\Models\Announcement;
use App\Services\ExportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected ExportService $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Mengarahkan dan memuat data dashboard berdasarkan peran (Role) pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isGuru()) {
            return $this->guruDashboard($user);
        } elseif ($user->isMurid()) {
            return $this->muridDashboard($user);
        }

        abort(403, 'Peran pengguna tidak dikenal.');
    }

    /**
     * Memuat statistik global untuk Dashboard Admin.
     */
    protected function adminDashboard()
    {
        $stats = [
            'total_murid' => Murid::count(),
            'total_guru' => Guru::count(),
            'total_tempat_pkl' => TempatPkl::count(),
            'total_jurnal' => Jurnal::count(),
            'jurnal_disetujui' => Jurnal::where('status_jurnal', 'disetujui')->count(),
            'jurnal_menunggu' => Jurnal::where('status_jurnal', 'menunggu')->count(),
            'unplotted_count' => Murid::where(function($q) {
                $q->whereNull('tempat_pkl_id')->orWhereNull('guru_id');
            })->count(),
        ];

        // Statistik Status Jurnal
        $statusStats = [
            ['status' => 'Disetujui', 'count' => $stats['jurnal_disetujui']],
            ['status' => 'Menunggu Review', 'count' => $stats['jurnal_menunggu']],
        ];

        // Statistik Jurnal Bulanan pada tahun ini
        $monthlyStats = Jurnal::select(
                DB::raw('MONTH(tanggal_kegiatan) as month'),
                DB::raw('COUNT(id) as count')
            )
            ->whereYear('tanggal_kegiatan', now()->year)
            ->groupBy(DB::raw('MONTH(tanggal_kegiatan)'))
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => Carbon::create()->month($item->month)->translatedFormat('F'),
                    'value' => $item->count
                ];
            });

        return view('admin.dashboard', compact('stats', 'statusStats', 'monthlyStats'));
    }

    /**
     * Memuat statistik bimbingan untuk Dashboard Guru.
     */
    protected function guruDashboard(User $user)
    {
        $guru = $user->guru;
        $muridIds = $guru->murids()->pluck('id');

        $stats = [
            'total_murid_bimbingan' => $muridIds->count(),
            'jurnal_masuk_hari_ini' => Jurnal::whereIn('murid_id', $muridIds)->whereDate('created_at', now()->format('Y-m-d'))->count(),
            'jurnal_menunggu_review' => Jurnal::whereIn('murid_id', $muridIds)->where('status_jurnal', 'menunggu')->count(),
            'total_monitoring' => Monitoring::where('guru_id', $guru->id)->count(),
        ];

        // Tampilkan 5 monitoring terbaru yang dilakukan guru ini
        $recentMonitorings = Monitoring::where('guru_id', $guru->id)
            ->with('tempatPkl')
            ->orderBy('tanggal_kunjungan', 'desc')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact('stats', 'recentMonitorings'));
    }

    /**
     * Memuat statistik pencatatan harian untuk Dashboard Murid.
     */
    protected function muridDashboard(User $user)
    {
        $murid = $user->murid;

        $stats = [
            'total_jurnal' => Jurnal::where('murid_id', $murid->id)->count(),
            'jurnal_disetujui' => Jurnal::where('murid_id', $murid->id)->where('status_jurnal', 'disetujui')->count(),
            'jurnal_menunggu' => Jurnal::where('murid_id', $murid->id)->where('status_jurnal', 'menunggu')->count(),
            'jurnal_bulan_ini' => Jurnal::where('murid_id', $murid->id)
                ->whereMonth('tanggal_kegiatan', now()->month)
                ->whereYear('tanggal_kegiatan', now()->year)
                ->count(),
        ];

        // Ambil 5 pengumuman aktif terbaru untuk murid secara umum atau kelas spesifik
        $announcements = Announcement::where('published_at', '<=', now())
            ->where(function ($q) use ($murid) {
                $q->where('target_role', 'semua')
                  ->orWhere('target_role', 'murid')
                  ->where(function ($sq) use ($murid) {
                      $sq->whereNull('target_kelas')
                        ->orWhere('target_kelas', $murid->kelas);
                  });
            })
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        $hasFilledToday = Jurnal::where('murid_id', $murid->id)
            ->whereDate('tanggal_kegiatan', now()->format('Y-m-d'))
            ->exists();

        return view('murid.dashboard', compact('stats', 'announcements', 'hasFilledToday'));
    }

    /**
     * Ekspor rekap laporan bimbingan pembimbing dalam format PDF.
     */
    public function exportBimbinganPdf()
    {
        $guru = Auth::user()->guru;
        return $this->exportService->exportAdvisorReportPdf($guru);
    }

    /**
     * Ekspor rekap laporan bimbingan pembimbing dalam format Excel.
     */
    public function exportBimbinganExcel()
    {
        $guru = Auth::user()->guru;
        return $this->exportService->exportAdvisorReportExcel($guru);
    }
}
