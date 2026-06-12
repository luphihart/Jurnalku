<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatPkl;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class TempatPklController extends Controller
{
    /**
     * Menampilkan daftar Tempat PKL / Perusahaan.
     */
    public function index(Request $request)
    {
        $query = TempatPkl::query();

        // Pencarian global (Nama perusahaan, bidang usaha, alamat, nama pembimbing)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('bidang_usaha', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('nama_pembimbing', 'like', "%{$search}%");
        }

        $tempatPkls = $query->paginate(15);
        return view('admin.tempat_pkl.index', compact('tempatPkls'));
    }

    /**
     * Menyimpan data tempat PKL baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string',
            'bidang_usaha' => 'required|string|max:100',
            'alamat' => 'required|string',
            'nama_pembimbing' => 'required|string|max:100',
            'nomor_hp_pembimbing' => 'required|string|max:20',
        ]);

        $tempatPkl = TempatPkl::create($validated);

        AuditLogService::log("Menambahkan Tempat PKL baru: {$validated['nama_perusahaan']}");

        return redirect()->back()->with('success', 'Data tempat PKL berhasil ditambahkan.');
    }

    /**
     * Memperbarui data tempat PKL.
     */
    public function update(Request $request, TempatPkl $tempatPkl)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string',
            'bidang_usaha' => 'required|string|max:100',
            'alamat' => 'required|string',
            'nama_pembimbing' => 'required|string|max:100',
            'nomor_hp_pembimbing' => 'required|string|max:20',
        ]);

        $tempatPkl->update($validated);

        AuditLogService::log("Memperbarui data Tempat PKL ID: {$tempatPkl->id} ({$validated['nama_perusahaan']})");

        return redirect()->back()->with('success', 'Data tempat PKL berhasil diperbarui.');
    }

    /**
     * Menghapus data tempat PKL.
     */
    public function destroy(TempatPkl $tempatPkl)
    {
        $nama = $tempatPkl->nama_perusahaan;
        $tempatPkl->delete();

        AuditLogService::log("Menghapus Tempat PKL: {$nama}");

        return redirect()->back()->with('success', 'Data tempat PKL berhasil dihapus.');
    }
}
