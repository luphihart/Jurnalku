<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Murid\JournalController as MuridJournalController;
use App\Http\Controllers\Guru\ReviewController as GuruReviewController;
use App\Http\Controllers\Guru\MonitoringController as GuruMonitoringController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\MuridController as AdminMuridController;
use App\Http\Controllers\Admin\TempatPklController as AdminTempatPklController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\LogController as AdminLogController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ResetPasswordController as AdminResetPasswordController;

// Halaman utama: dialihkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Grup rute terotentikasi & akun aktif
Route::middleware(['auth', 'active'])->group(function () {
    
    // Dashboard dinamis (otomatis mengarahkan berdasarkan role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Menandai semua notifikasi dibaca
    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    })->name('notifications.read-all');

    // Manajemen profil mandiri (semua role)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ==========================================
    // GRUP RUTE: MURID (ROLE: MURID)
    // ==========================================
    Route::middleware(['role:murid'])->prefix('murid')->name('murid.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Cetak laporan PDF jurnal pribadi
        Route::get('/jurnal/export-pdf', [MuridJournalController::class, 'exportPdf'])->name('journal.export-pdf');
        
        // CRUD Jurnal harian
        Route::resource('journal', MuridJournalController::class);
    });

    // ==========================================
    // GRUP RUTE: GURU PEMBIMBING (ROLE: GURU)
    // ==========================================
    Route::middleware(['role:guru'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Review & persetujuan jurnal bimbingan
        Route::get('/review-jurnal', [GuruReviewController::class, 'index'])->name('review.index');
        Route::get('/review-jurnal/export-pdf/{murid}', [GuruReviewController::class, 'exportMuridJournalPdf'])->name('review.export-pdf');
        Route::get('/review-jurnal/{jurnal}', [GuruReviewController::class, 'show'])->name('review.show');
        Route::post('/review-jurnal/{jurnal}/approve', [GuruReviewController::class, 'approve'])->name('review.approve');
        Route::post('/review-jurnal/{jurnal}/revision', [GuruReviewController::class, 'revision'])->name('review.revision');
        Route::get('/review-jurnal/{jurnal}/edit', [GuruReviewController::class, 'edit'])->name('review.edit');
        Route::patch('/review-jurnal/{jurnal}', [GuruReviewController::class, 'update'])->name('review.update');
        Route::delete('/review-jurnal/{jurnal}', [GuruReviewController::class, 'destroy'])->name('review.destroy');

        // Cetak PDF Catatan Kunjungan Monitoring
        Route::get('/monitoring/{monitoring}/print', [GuruMonitoringController::class, 'printPdf'])->name('monitoring.print');
        
        // Cetak laporan bimbingan guru
        Route::get('/rekap-bimbingan/pdf', [DashboardController::class, 'exportBimbinganPdf'])->name('rekap-bimbingan.pdf');
        Route::get('/rekap-bimbingan/excel', [DashboardController::class, 'exportBimbinganExcel'])->name('rekap-bimbingan.excel');
        
        // CRUD Monitoring kunjungan industri
        Route::resource('monitoring', GuruMonitoringController::class);
    });

    // ==========================================
    // GRUP RUTE: ADMINISTRATOR (ROLE: ADMIN)
    // ==========================================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Guru: CRUD + Import/Export Excel
        Route::get('/guru/template', [AdminGuruController::class, 'downloadTemplate'])->name('guru.template');
        Route::post('/guru/import', [AdminGuruController::class, 'importExcel'])->name('guru.import');
        Route::get('/guru/export', [AdminGuruController::class, 'exportExcel'])->name('guru.export');
        Route::resource('guru', AdminGuruController::class);

        // Master Murid: CRUD + Import/Export Excel
        Route::get('/murid/template', [AdminMuridController::class, 'downloadTemplate'])->name('murid.template');
        Route::post('/murid/import', [AdminMuridController::class, 'importExcel'])->name('murid.import');
        Route::get('/murid/export', [AdminMuridController::class, 'exportExcel'])->name('murid.export');
        Route::resource('murid', AdminMuridController::class);

        // Master Tempat PKL
        Route::resource('tempat-pkl', AdminTempatPklController::class);

        // Plotting Penempatan PKL
        Route::get('/plotting', [\App\Http\Controllers\Admin\PlottingController::class, 'index'])->name('plotting.index');
        Route::put('/plotting/{murid}', [\App\Http\Controllers\Admin\PlottingController::class, 'update'])->name('plotting.update');
        Route::post('/plotting/bulk', [\App\Http\Controllers\Admin\PlottingController::class, 'bulkUpdate'])->name('plotting.bulk');
        Route::delete('/plotting/{murid}', [\App\Http\Controllers\Admin\PlottingController::class, 'destroy'])->name('plotting.destroy');

        // CRUD Pengumuman PKL
        Route::resource('announcement', AdminAnnouncementController::class);

        // Reset Password Pengguna & Aktivasi Akun
        Route::post('/reset-password/{user}/reset', [AdminResetPasswordController::class, 'reset'])->name('reset-password.reset');
        Route::post('/reset-password/{user}/toggle', [AdminResetPasswordController::class, 'toggleStatus'])->name('reset-password.toggle');

        // Logs: Audit Log & Login Histories Unified
        Route::get('/logs', [AdminLogController::class, 'index'])->name('logs.index');

        // Pengaturan Identitas Sekolah & Branding
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });

});

require __DIR__.'/auth.php';
