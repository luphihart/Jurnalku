<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageService
{
    protected ImageManager $manager;

    public function __construct()
    {
        // Inisialisasi ImageManager dengan driver GD (cocok untuk shared hosting)
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Memproses foto jurnal: resize, watermark, konversi ke WebP, dan simpan.
     *
     * @param UploadedFile $file
     * @param string $studentName
     * @param string $date
     * @return string Path file relatif yang disimpan (misal: 'jurnals/filename.webp')
     */
    public function processJournalPhoto(UploadedFile $file, string $studentName, string $date): string
    {
        // 1. Generate nama file unik dengan ekstensi .webp
        $filename = md5(uniqid() . time()) . '.webp';
        $directory = 'jurnals';
        
        // Pastikan direktori penyimpanan ada
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        $fullPath = Storage::disk('public')->path($directory . '/' . $filename);

        // 2. Baca gambar menggunakan Intervention Image
        $image = $this->manager->read($file->getRealPath());

        // 3. Resize maksimal 1600px (menjaga aspect ratio)
        $image->scaleDown(width: 1600, height: 1600);

        // 4. Hitung posisi watermark (Kanan Bawah)
        $width = $image->width();
        $height = $image->height();
        
        $x = $width - 25;
        $y = $height - 25;

        // Susun teks watermark sederhana
        $watermarkText = "JURNALKU | " . strtoupper($studentName) . " | " . $date;

        // Tentukan path font (Gunakan Inter jika ada, atau fallback ke default system font)
        $fontPath = public_path('fonts/Inter-Medium.ttf');
        $hasCustomFont = file_exists($fontPath);

        // Tentukan ukuran font berdasarkan lebar gambar agar proporsional (sekitar 1.5% dari lebar)
        $fontSize = max(12, min(24, round($width * 0.015)));

        // 5. Tambahkan watermark
        // A. Draw Shadow (Bayangan hitam tipis untuk readability di background putih)
        $image->text($watermarkText, $x + 1, $y + 1, function ($font) use ($hasCustomFont, $fontPath, $fontSize) {
            if ($hasCustomFont) {
                $font->filename($fontPath);
            }
            $font->size($fontSize);
            $font->color('rgba(0, 0, 0, 0.35)'); // Hitam 35% opacity
            $font->align('right');
            $font->valign('bottom');
        });

        // B. Draw Main Text (Teks putih semi transparan)
        $image->text($watermarkText, $x, $y, function ($font) use ($hasCustomFont, $fontPath, $fontSize) {
            if ($hasCustomFont) {
                $font->filename($fontPath);
            }
            $font->size($fontSize);
            $font->color('rgba(255, 255, 255, 0.55)'); // Putih 55% opacity
            $font->align('right');
            $font->valign('bottom');
        });

        // 6. Simpan gambar dalam format WebP dengan kualitas 75%
        $image->toWebp(75)->save($fullPath);

        // Paksa pembersihan memori (sangat penting untuk shared hosting)
        gc_collect_cycles();

        return 'jurnals/' . $filename;
    }

    /**
     * Memproses foto monitoring kunjungan guru: resize, watermark, konversi ke WebP, dan simpan.
     *
     * @param UploadedFile $file
     * @param string $guruName
     * @param string $date
     * @return string Path file relatif yang disimpan (misal: 'monitorings/filename.webp')
     */
    public function processMonitoringPhoto(UploadedFile $file, string $guruName, string $date): string
    {
        // 1. Generate nama file unik dengan ekstensi .webp
        $filename = md5(uniqid() . time()) . '.webp';
        $directory = 'monitorings';
        
        // Pastikan direktori penyimpanan ada
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        $fullPath = Storage::disk('public')->path($directory . '/' . $filename);

        // 2. Baca gambar menggunakan Intervention Image
        $image = $this->manager->read($file->getRealPath());

        // 3. Resize maksimal 1600px
        $image->scaleDown(width: 1600, height: 1600);

        // 4. Hitung posisi watermark (Kanan Bawah)
        $width = $image->width();
        $height = $image->height();
        
        $x = $width - 25;
        $y = $height - 25;

        // Susun teks watermark sederhana khusus monitoring
        $watermarkText = "JURNALKU | MONITORING | " . strtoupper($guruName) . " | " . $date;

        // Tentukan path font
        $fontPath = public_path('fonts/Inter-Medium.ttf');
        $hasCustomFont = file_exists($fontPath);
        $fontSize = max(12, min(24, round($width * 0.015)));

        // 5. Tambahkan watermark
        // A. Draw Shadow
        $image->text($watermarkText, $x + 1, $y + 1, function ($font) use ($hasCustomFont, $fontPath, $fontSize) {
            if ($hasCustomFont) {
                $font->filename($fontPath);
            }
            $font->size($fontSize);
            $font->color('rgba(0, 0, 0, 0.35)');
            $font->align('right');
            $font->valign('bottom');
        });

        // B. Draw Main Text
        $image->text($watermarkText, $x, $y, function ($font) use ($hasCustomFont, $fontPath, $fontSize) {
            if ($hasCustomFont) {
                $font->filename($fontPath);
            }
            $font->size($fontSize);
            $font->color('rgba(255, 255, 255, 0.55)');
            $font->align('right');
            $font->valign('bottom');
        });

        // 6. Simpan gambar dalam format WebP dengan kualitas 75%
        $image->toWebp(75)->save($fullPath);

        // Paksa pembersihan memori
        gc_collect_cycles();

        return 'monitorings/' . $filename;
    }

    /**
     * Memproses foto profil / avatar pengguna: crop & resize 400x400, konversi WebP.
     *
     * @param UploadedFile $file
     * @return string Path file relatif yang disimpan (misal: 'avatars/filename.webp')
     */
    public function processAvatar(UploadedFile $file): string
    {
        $filename = md5(uniqid() . time()) . '.webp';
        $directory = 'avatars';
        
        // Pastikan direktori penyimpanan ada
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        $fullPath = Storage::disk('public')->path($directory . '/' . $filename);

        // Baca dan manipulasi gambar (Crop + Resize to 400x400 square)
        $image = $this->manager->read($file->getRealPath());
        $image->cover(400, 400);
        $image->toWebp(80)->save($fullPath);

        gc_collect_cycles();

        return 'avatars/' . $filename;
    }
}
