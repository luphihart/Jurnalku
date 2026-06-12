<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru;
use App\Imports\GurusImport;
use App\Exports\GurusExport;
use App\Exports\GuruTemplateExport;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    /**
     * Menampilkan daftar Guru Pembimbing.
     */
    public function index(Request $request)
    {
        $query = Guru::with('user');

        // Pencarian global (NIP, nama, email)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $gurus = $query->paginate(15);
        return view('admin.guru.index', compact('gurus'));
    }

    /**
     * Menyimpan data Guru baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|unique:gurus,nip',
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['nip']), // Default password adalah NIP
                'role' => 'guru',
                'is_active' => true,
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
            ]);

            AuditLogService::log("Menambahkan Guru Pembimbing baru: {$validated['name']} (NIP: {$validated['nip']})");
        });

        return redirect()->back()->with('success', 'Data guru pembimbing berhasil ditambahkan.');
    }

    /**
     * Memperbarui data Guru.
     */
    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip' => 'required|string|unique:gurus,nip,' . $guru->id,
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'phone' => 'nullable|string',
        ]);

        DB::transaction(function () use ($guru, $validated) {
            $guru->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ]);

            $guru->update([
                'nip' => $validated['nip'],
            ]);

            AuditLogService::log("Memperbarui data Guru Pembimbing NIP: {$validated['nip']}");
        });

        return redirect()->back()->with('success', 'Data guru pembimbing berhasil diperbarui.');
    }

    /**
     * Menghapus Guru pembimbing.
     */
    public function destroy(Guru $guru)
    {
        DB::transaction(function () use ($guru) {
            $name = $guru->user->name;
            $nip = $guru->nip;
            
            // CASCADE delete di database akan otomatis menghapus profil guru ketika user dihapus
            $guru->user->delete();

            AuditLogService::log("Menghapus Guru Pembimbing: {$name} (NIP: {$nip})");
        });

        return redirect()->back()->with('success', 'Data guru pembimbing berhasil dihapus.');
    }

    /**
     * Impor guru pembimbing dari berkas Excel.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        Excel::import(new GurusImport, $request->file('file'));

        AuditLogService::log("Mengimpor data Guru Pembimbing dari file Excel");

        return redirect()->back()->with('success', 'Data guru pembimbing berhasil diimpor.');
    }

    /**
     * Ekspor seluruh guru pembimbing ke Excel.
     */
    public function exportExcel()
    {
        AuditLogService::log("Mengekspor seluruh data Guru Pembimbing ke file Excel");
        return Excel::download(new GurusExport, 'DATA_GURU_PEMBIMBING.xlsx');
    }

    /**
     * Download template Excel untuk impor data guru.
     */
    public function downloadTemplate()
    {
        AuditLogService::log("Mengunduh file template Excel Guru Pembimbing");
        return Excel::download(new GuruTemplateExport, 'TEMPLATE_IMPORT_GURU.xlsx');
    }
}
