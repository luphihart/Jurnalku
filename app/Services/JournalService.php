<?php

namespace App\Services;

use App\Models\Jurnal;
use App\Models\JurnalFoto;
use App\Models\Murid;
use App\Notifications\JournalCreatedNotification;
use App\Notifications\JournalApprovedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JournalService
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Membuat jurnal baru untuk murid tertentu.
     *
     * @param Murid $murid
     * @param array $data
     * @param array $photos Array of UploadedFile
     * @return Jurnal
     */
    public function storeJournal(Murid $murid, array $data, array $photos): Jurnal
    {
        return DB::transaction(function () use ($murid, $data, $photos) {
            // 1. Simpan data jurnal
            $jurnal = Jurnal::create([
                'murid_id' => $murid->id,
                'tanggal_kegiatan' => $data['tanggal_kegiatan'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'deskripsi_kegiatan' => $data['deskripsi_kegiatan'],
                'kendala' => $data['kendala'] ?? null,
                'status_jurnal' => 'menunggu', // Default status harian
            ]);

            // 2. Proses foto-foto kegiatan
            foreach ($photos as $photo) {
                $savedPath = $this->imageService->processJournalPhoto(
                    $photo,
                    $murid->user->name,
                    $data['tanggal_kegiatan']
                );

                JurnalFoto::create([
                    'jurnal_id' => $jurnal->id,
                    'path' => $savedPath,
                ]);
            }

            // 3. Log ke Audit Log
            AuditLogService::log(
                "Mengisi Jurnal Harian baru untuk tanggal " . $data['tanggal_kegiatan'],
                ['jurnal_id' => $jurnal->id, 'data' => $data]
            );

            // 4. Kirim notifikasi database ke Guru Pembimbing jika ditugaskan
            if ($murid->guru && $murid->guru->user) {
                $murid->guru->user->notify(new JournalCreatedNotification($jurnal));
            }

            return $jurnal;
        });
    }

    /**
     * Mengubah isi jurnal.
     *
     * @param Jurnal $jurnal
     * @param array $data
     * @param array $newPhotos Array of UploadedFile
     * @param array $deletedPhotoIds Array of JurnalFoto IDs
     * @return Jurnal
     */
    public function updateJournal(Jurnal $jurnal, array $data, array $newPhotos = [], array $deletedPhotoIds = []): Jurnal
    {
        return DB::transaction(function () use ($jurnal, $data, $newPhotos, $deletedPhotoIds) {
            $oldData = $jurnal->only([
                'tanggal_kegiatan',
                'jam_mulai',
                'jam_selesai',
                'deskripsi_kegiatan',
                'kendala',
                'status_jurnal',
            ]);

            // 1. Update data dasar jurnal
            $statusJurnal = $data['status_jurnal'] ?? (
                $jurnal->status_jurnal === 'revisi' ? 'menunggu' : $jurnal->status_jurnal
            );

            $jurnal->update([
                'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? $jurnal->tanggal_kegiatan,
                'jam_mulai' => $data['jam_mulai'] ?? $jurnal->jam_mulai,
                'jam_selesai' => $data['jam_selesai'] ?? $jurnal->jam_selesai,
                'deskripsi_kegiatan' => $data['deskripsi_kegiatan'] ?? $jurnal->deskripsi_kegiatan,
                'kendala' => $data['kendala'] ?? $jurnal->kendala,
                'status_jurnal' => $statusJurnal,
            ]);

            // 2. Hapus foto yang dipilih
            if (!empty($deletedPhotoIds)) {
                $photosToDelete = JurnalFoto::whereIn('id', $deletedPhotoIds)
                    ->where('jurnal_id', $jurnal->id)
                    ->get();

                foreach ($photosToDelete as $photo) {
                    if (Storage::disk('public')->exists($photo->path)) {
                        Storage::disk('public')->delete($photo->path);
                    }
                    $photo->delete();
                }
            }

            // 3. Tambahkan foto-foto baru (maks 5 foto gabungan total)
            if (!empty($newPhotos)) {
                $currentPhotosCount = $jurnal->fotos()->count();
                $allowableNewPhotos = 5 - $currentPhotosCount;

                $addedCount = 0;
                foreach ($newPhotos as $photo) {
                    if ($addedCount >= $allowableNewPhotos) break;

                    $savedPath = $this->imageService->processJournalPhoto(
                        $photo,
                        $jurnal->murid->user->name,
                        $jurnal->tanggal_kegiatan->format('Y-m-d')
                    );

                    JurnalFoto::create([
                        'jurnal_id' => $jurnal->id,
                        'path' => $savedPath,
                    ]);
                    $addedCount++;
                }
            }

            // 4. Log audit perubahan
            AuditLogService::log(
                "Mengubah Jurnal Harian tanggal " . $jurnal->tanggal_kegiatan->format('d-m-Y') . " (ID: {$jurnal->id})",
                [
                    'sebelum' => $oldData, 
                    'sesudah' => $jurnal->fresh()->only(['tanggal_kegiatan', 'jam_mulai', 'jam_selesai', 'deskripsi_kegiatan', 'kendala', 'status_jurnal'])
                ]
            );

            return $jurnal;
        });
    }

    /**
     * Menyetujui jurnal (Approve).
     *
     * @param Jurnal $jurnal
     */
    public function approveJournal(Jurnal $jurnal): void
    {
        DB::transaction(function () use ($jurnal) {
            $jurnal->update(['status_jurnal' => 'disetujui']);

            // Kirim notifikasi database ke Murid
            if ($jurnal->murid && $jurnal->murid->user) {
                $jurnal->murid->user->notify(new JournalApprovedNotification($jurnal));
            }

            // Log Audit
            AuditLogService::log(
                "Menyetujui Jurnal ID: {$jurnal->id} milik murid " . $jurnal->murid->user->name,
                ['jurnal_id' => $jurnal->id]
            );
        });
    }

    /**
     * Menghapus jurnal (Soft Delete).
     *
     * @param Jurnal $jurnal
     */
    public function deleteJournal(Jurnal $jurnal): void
    {
        DB::transaction(function () use ($jurnal) {
            $jurnal->delete(); // Soft delete

            // Log Audit
            AuditLogService::log(
                "Menghapus Jurnal (Soft Delete) ID: {$jurnal->id} milik murid " . $jurnal->murid->user->name,
                ['jurnal_id' => $jurnal->id]
            );
        });
    }
}
