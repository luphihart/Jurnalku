<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Murid;
use App\Models\Guru;
use App\Models\TempatPkl;
use App\Imports\MuridsImport;
use App\Exports\MuridsExport;
use App\Exports\MuridTemplateExport;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class MuridController extends Controller
{
    /**
     * Menampilkan daftar Murid PKL.
     */
    public function index(Request $request)
    {
        $query = Murid::with(['user', 'guru.user', 'tempatPkl']);

        // Pencarian global (NIS, nama, email, kelas, jurusan)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status PKL
        if ($request->filled('status_pkl')) {
            $query->where('status_pkl', $request->input('status_pkl'));
        }

        // Filter kelas
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->input('kelas'));
        }

        $murids = $query->paginate(15);

        // Ambil data untuk opsi pilihan form modal
        $gurus = Guru::with('user')->get();
        $tempatPkls = TempatPkl::all();
        $kelases = Murid::select('kelas')->distinct()->pluck('kelas');

        return view('admin.murid.index', compact('murids', 'gurus', 'tempatPkls', 'kelases'));
    }

    /**
     * Menyimpan data Murid baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:murids,nis',
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
            'tgl_mulai_pkl' => 'required|date',
            'tgl_selesai_pkl' => 'required|date|after:tgl_mulai_pkl',
            'status_pkl' => 'required|in:belum,aktif,selesai',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['nis']), // Default password adalah NIS
                'role' => 'murid',
                'is_active' => true,
            ]);

            Murid::create([
                'user_id' => $user->id,
                'nis' => $validated['nis'],
                'kelas' => $validated['kelas'],
                'jurusan' => $validated['jurusan'],
                'tgl_mulai_pkl' => $validated['tgl_mulai_pkl'],
                'tgl_selesai_pkl' => $validated['tgl_selesai_pkl'],
                'status_pkl' => $validated['status_pkl'],
            ]);

            AuditLogService::log("Menambahkan Murid baru: {$validated['name']} (NIS: {$validated['nis']})");
        });

        return redirect()->back()->with('success', 'Data murid berhasil ditambahkan.');
    }

    /**
     * Memperbarui data Murid.
     */
    public function update(Request $request, Murid $murid)
    {
        $validated = $request->validate([
            'nis' => 'required|string|unique:murids,nis,' . $murid->id,
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $murid->user_id,
            'phone' => 'nullable|string',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
            'tgl_mulai_pkl' => 'required|date',
            'tgl_selesai_pkl' => 'required|date|after:tgl_mulai_pkl',
            'status_pkl' => 'required|in:belum,aktif,selesai',
        ]);

        DB::transaction(function () use ($murid, $validated) {
            $murid->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ]);

            $murid->update([
                'nis' => $validated['nis'],
                'kelas' => $validated['kelas'],
                'jurusan' => $validated['jurusan'],
                'tgl_mulai_pkl' => $validated['tgl_mulai_pkl'],
                'tgl_selesai_pkl' => $validated['tgl_selesai_pkl'],
                'status_pkl' => $validated['status_pkl'],
            ]);

            AuditLogService::log("Memperbarui data Murid NIS: {$validated['nis']}");
        });

        return redirect()->back()->with('success', 'Data murid berhasil diperbarui.');
    }

    /**
     * Menghapus Murid.
     */
    public function destroy(Murid $murid)
    {
        DB::transaction(function () use ($murid) {
            $name = $murid->user->name;
            $nis = $murid->nis;

            // Cascade delete di DB akan menghapus record murid secara otomatis
            $murid->user->delete();

            AuditLogService::log("Menghapus Murid: {$name} (NIS: {$nis})");
        });

        return redirect()->back()->with('success', 'Data murid berhasil dihapus.');
    }

    /**
     * Impor data murid dari berkas Excel.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        Excel::import(new MuridsImport, $request->file('file'));

        AuditLogService::log("Mengimpor data Murid dari file Excel");

        return redirect()->back()->with('success', 'Data murid berhasil diimpor.');
    }

    /**
     * Ekspor seluruh murid ke Excel.
     */
    public function exportExcel()
    {
        AuditLogService::log("Mengekspor seluruh data Murid ke file Excel");
        return Excel::download(new MuridsExport, 'DATA_MURID_PKL.xlsx');
    }

    /**
     * Download template Excel untuk impor data murid.
     */
    public function downloadTemplate()
    {
        AuditLogService::log("Mengunduh file template Excel Murid");
        return Excel::download(new MuridTemplateExport, 'TEMPLATE_IMPORT_MURID.xlsx');
    }
}
