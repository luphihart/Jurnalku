<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman formulir pengaturan sekolah.
     */
    public function index()
    {
        return view('admin.setting.index');
    }

    /**
     * Simpan/Perbarui pengaturan sekolah.
     */
    public function update(Request $request)
    {
        $request->validate([
            'brand_nama_sekolah' => 'required|string|max:255',
            'brand_teks_footer' => 'required|string|max:255',
            'brand_alamat_sekolah' => 'required|string',
            'brand_kepala_sekolah' => 'nullable|string|max:255',
            'brand_nip_kepala_sekolah' => 'nullable|string|max:255',
            'brand_website' => 'nullable|url|max:255',
            'brand_logo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $keys = [
            'brand_nama_sekolah',
            'brand_teks_footer',
            'brand_alamat_sekolah',
            'brand_kepala_sekolah',
            'brand_nip_kepala_sekolah',
            'brand_website',
        ];

        foreach ($keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key)]
            );
            Cache::forget('setting_' . $key);
        }

        if ($request->hasFile('brand_logo')) {
            $oldLogo = setting('brand_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('brand_logo')->store('logos', 'public');
            Setting::updateOrCreate(
                ['key' => 'brand_logo'],
                ['value' => $path]
            );
            Cache::forget('setting_brand_logo');
        }

        AuditLogService::log('Memperbarui Pengaturan Identitas & Branding Sekolah', $request->except(['_token', 'brand_logo']));

        return redirect()->back()->with('success', 'Pengaturan identitas sekolah berhasil diperbarui.');
    }
}
