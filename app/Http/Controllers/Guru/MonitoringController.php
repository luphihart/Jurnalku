<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Monitoring;
use App\Models\MonitoringFoto;
use App\Models\MonitoringMurid;
use App\Models\TempatPkl;
use App\Models\Murid;
use App\Services\ImageService;
use App\Services\ExportService;
use App\Services\AuditLogService;
use App\Notifications\MonitoringCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MonitoringController extends Controller
{
    protected ImageService $imageService;
    protected ExportService $exportService;

    public function __construct(ImageService $imageService, ExportService $exportService)
    {
        $this->imageService = $imageService;
        $this->exportService = $exportService;
    }

    /**
     * Tampilkan riwayat kunjungan monitoring oleh guru ini.
     */
    public function index()
    {
        $guru = Auth::user()->guru;

        $monitorings = Monitoring::where('guru_id', $guru->id)
            ->with(['tempatPkl', 'monitoringMurids.murid.user'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->paginate(15);

        return view('guru.monitoring.index', compact('monitorings'));
    }

    /**
     * Form mencatat kunjungan baru.
     */
    public function create()
    {
        $guru = Auth::user()->guru;

        // Ambil semua tempat PKL
        $tempatPkls = TempatPkl::all();

        // Ambil murid-murid bimbingan guru ini
        $murids = Murid::where('guru_id', $guru->id)->with('user', 'tempatPkl')->get();

        return view('guru.monitoring.create', compact('tempatPkls', 'murids'));
    }

    /**
     * Menyimpan catatan monitoring baru.
     */
    public function store(Request $request)
    {
        $guru = Auth::user()->guru;

        $validated = $request->validate([
            'tempat_pkl_id' => 'required|exists:tempat_pkls,id',
            'tanggal_kunjungan' => 'required|date',
            'catatan_monitoring' => 'required|string',
            'murid_ids' => 'required|array|min:1',
            'murid_ids.*' => 'required|exists:murids,id',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
        ], [
            'murid_ids.required' => 'Minimal 1 murid yang dikunjungi wajib dipilih.',
            'photos.max' => 'Maksimal 5 foto dokumentasi yang diperbolehkan.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        DB::transaction(function () use ($guru, $validated, $request) {
            // 1. Simpan monitoring utama
            $monitoring = Monitoring::create([
                'guru_id' => $guru->id,
                'tempat_pkl_id' => $validated['tempat_pkl_id'],
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'catatan_monitoring' => $validated['catatan_monitoring'],
            ]);

            // 2. Hubungkan murid yang dikunjungi
            foreach ($validated['murid_ids'] as $muridId) {
                MonitoringMurid::create([
                    'monitoring_id' => $monitoring->id,
                    'murid_id' => $muridId,
                ]);

                // Kirim notifikasi database ke murid bersangkutan
                $murid = Murid::find($muridId);
                if ($murid && $murid->user) {
                    $murid->user->notify(new MonitoringCreatedNotification($monitoring));
                }
            }

            // 3. Proses foto dokumentasi
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $savedPath = $this->imageService->processMonitoringPhoto(
                        $photo,
                        $guru->user->name,
                        $validated['tanggal_kunjungan']
                    );

                    MonitoringFoto::create([
                        'monitoring_id' => $monitoring->id,
                        'path' => $savedPath,
                    ]);
                }
            }

            // 4. Log Audit
            AuditLogService::log(
                "Mencatat Kunjungan Monitoring baru ke ID Perusahaan: " . $validated['tempat_pkl_id'],
                ['monitoring_id' => $monitoring->id, 'data' => $validated]
            );
        });

        return redirect()->route('guru.monitoring.index')->with('success', 'Catatan monitoring kunjungan berhasil disimpan.');
    }

    /**
     * Form edit catatan monitoring.
     */
    public function edit(Monitoring $monitoring)
    {
        $this->authorizeGuruMonitoring($monitoring);
        $guru = Auth::user()->guru;

        $tempatPkls = TempatPkl::all();
        $murids = Murid::where('guru_id', $guru->id)->with('user', 'tempatPkl')->get();
        
        $selectedMuridIds = $monitoring->monitoringMurids()->pluck('murid_id')->toArray();
        $monitoring->load('fotos');

        return view('guru.monitoring.edit', compact('monitoring', 'tempatPkls', 'murids', 'selectedMuridIds'));
    }

    /**
     * Memperbarui catatan monitoring.
     */
    public function update(Request $request, Monitoring $monitoring)
    {
        $this->authorizeGuruMonitoring($monitoring);
        $guru = Auth::user()->guru;

        $validated = $request->validate([
            'tempat_pkl_id' => 'required|exists:tempat_pkls,id',
            'tanggal_kunjungan' => 'required|date',
            'catatan_monitoring' => 'required|string',
            'murid_ids' => 'required|array|min:1',
            'murid_ids.*' => 'required|exists:murids,id',
            'new_photos' => 'nullable|array|max:5',
            'new_photos.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'deleted_photos' => 'nullable|array',
            'deleted_photos.*' => 'integer|exists:monitoring_fotos,id',
        ], [
            'murid_ids.required' => 'Minimal 1 murid yang dikunjungi wajib dipilih.',
            'new_photos.max' => 'Maksimal 5 foto dokumentasi yang diperbolehkan.',
        ]);

        DB::transaction(function () use ($monitoring, $guru, $validated, $request) {
            $oldData = $monitoring->only(['tempat_pkl_id', 'tanggal_kunjungan', 'catatan_monitoring']);

            // 1. Update data utama
            $monitoring->update([
                'tempat_pkl_id' => $validated['tempat_pkl_id'],
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'catatan_monitoring' => $validated['catatan_monitoring'],
            ]);

            // 2. Hubungkan murid yang dikunjungi (bersihkan relasi lama dulu)
            $monitoring->monitoringMurids()->delete();
            foreach ($validated['murid_ids'] as $muridId) {
                MonitoringMurid::create([
                    'monitoring_id' => $monitoring->id,
                    'murid_id' => $muridId,
                ]);
            }

            // 3. Hapus foto dokumentasi lama yang dicentang
            if ($request->filled('deleted_photos')) {
                $photosToDelete = MonitoringFoto::whereIn('id', $request->input('deleted_photos'))
                    ->where('monitoring_id', $monitoring->id)
                    ->get();

                foreach ($photosToDelete as $photo) {
                    if (Storage::disk('public')->exists($photo->path)) {
                        Storage::disk('public')->delete($photo->path);
                    }
                    $photo->delete();
                }
            }

            // 4. Tambah foto dokumentasi baru (maks 5 foto gabungan total)
            if ($request->hasFile('new_photos')) {
                $currentPhotosCount = $monitoring->fotos()->count();
                $allowableNewPhotos = 5 - $currentPhotosCount;

                $addedCount = 0;
                foreach ($request->file('new_photos') as $photo) {
                    if ($addedCount >= $allowableNewPhotos) break;

                    $savedPath = $this->imageService->processMonitoringPhoto(
                        $photo,
                        $guru->user->name,
                        $validated['tanggal_kunjungan']
                    );

                    MonitoringFoto::create([
                        'monitoring_id' => $monitoring->id,
                        'path' => $savedPath,
                    ]);
                    $addedCount++;
                }
            }

            // 5. Log Audit
            AuditLogService::log(
                "Memperbarui Kunjungan Monitoring ID: {$monitoring->id}",
                ['sebelum' => $oldData, 'sesudah' => $monitoring->fresh()->only(['tempat_pkl_id', 'tanggal_kunjungan', 'catatan_monitoring'])]
            );
        });

        return redirect()->route('guru.monitoring.index')->with('success', 'Catatan monitoring kunjungan berhasil diperbarui.');
    }

    /**
     * Menghapus catatan monitoring beserta berkas foto fisiknya.
     */
    public function destroy(Monitoring $monitoring)
    {
        $this->authorizeGuruMonitoring($monitoring);

        DB::transaction(function () use ($monitoring) {
            // Hapus fisik foto dokumentasi
            $fotos = $monitoring->fotos;
            foreach ($fotos as $foto) {
                if (Storage::disk('public')->exists($foto->path)) {
                    Storage::disk('public')->delete($foto->path);
                }
                $foto->delete();
            }

            // Hapus murid terhubung
            $monitoring->monitoringMurids()->delete();

            // Hapus log monitoring utama
            $monitoring->delete();

            // Log Audit
            AuditLogService::log(
                "Menghapus Kunjungan Monitoring ID: {$monitoring->id} ke perusahaan: " . $monitoring->tempatPkl->nama_perusahaan
            );
        });

        return redirect()->route('guru.monitoring.index')->with('success', 'Catatan monitoring kunjungan berhasil dihapus.');
    }

    /**
     * Cetak berkas PDF monitoring kunjungan.
     */
    public function printPdf(Monitoring $monitoring)
    {
        $this->authorizeGuruMonitoring($monitoring);
        return $this->exportService->exportMonitoringPdf($monitoring);
    }

    /**
     * Proteksi kepemilikan monitoring.
     */
    protected function authorizeGuruMonitoring(Monitoring $monitoring): void
    {
        $guru = Auth::user()->guru;
        if ($monitoring->guru_id !== $guru->id) {
            abort(403, 'Akses ditolak. Anda bukan pemilik dari catatan monitoring kunjungan ini.');
        }
    }
}
