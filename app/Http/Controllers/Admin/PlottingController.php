<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use App\Models\Guru;
use App\Models\TempatPkl;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class PlottingController extends Controller
{
    /**
     * Menampilkan daftar plotting siswa.
     */
    public function index(Request $request)
    {
        $query = Murid::with(['user', 'guru.user', 'tempatPkl']);

        // Pencarian (Nama Siswa, NIS, Nama Perusahaan, Nama Guru)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('tempatPkl', function ($pq) use ($search) {
                      $pq->where('nama_perusahaan', 'like', "%{$search}%");
                  })
                  ->orWhereHas('guru.user', function ($gq) use ($search) {
                      $gq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Kelas
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->input('kelas'));
        }

        // Filter Status Plotting
        if ($request->filled('status_plotting')) {
            $status = $request->input('status_plotting');
            if ($status === 'plotted') {
                $query->whereNotNull('tempat_pkl_id')->whereNotNull('guru_id');
            } elseif ($status === 'unplotted') {
                $query->where(function ($q) {
                    $q->whereNull('tempat_pkl_id')->orWhereNull('guru_id');
                });
            }
        }

        $murids = $query->paginate(15);

        // Pilihan filter & dropdown modal
        $kelases = Murid::select('kelas')->distinct()->pluck('kelas')->filter()->values();
        $gurus = Guru::with('user')->get();
        $tempatPkls = TempatPkl::all();
        $unplottedMurids = Murid::where(function ($q) {
            $q->whereNull('tempat_pkl_id')->orWhereNull('guru_id');
        })->with('user')->get();

        return view('admin.plotting.index', compact('murids', 'kelases', 'gurus', 'tempatPkls', 'unplottedMurids'));
    }

    /**
     * Memperbarui plotting penempatan siswa (DU/DI dan Guru).
     */
    public function update(Request $request, Murid $murid)
    {
        $request->validate([
            'guru_id' => 'nullable|exists:gurus,id',
            'tempat_pkl_id' => 'nullable|exists:tempat_pkls,id',
            'tgl_mulai_pkl' => 'nullable|date',
            'tgl_selesai_pkl' => 'nullable|date',
        ]);

        $oldGuru = $murid->guru ? $murid->guru->user->name : 'Belum Ditunjuk';
        $oldPkl = $murid->tempatPkl ? $murid->tempatPkl->nama_perusahaan : 'Belum Ditempatkan';

        $murid->update([
            'guru_id' => $request->input('guru_id') ?: null,
            'tempat_pkl_id' => $request->input('tempat_pkl_id') ?: null,
            'tgl_mulai_pkl' => $request->input('tgl_mulai_pkl') ?: $murid->tgl_mulai_pkl,
            'tgl_selesai_pkl' => $request->input('tgl_selesai_pkl') ?: $murid->tgl_selesai_pkl,
        ]);

        $newGuru = $murid->fresh()->guru ? $murid->fresh()->guru->user->name : 'Belum Ditunjuk';
        $newPkl = $murid->fresh()->tempatPkl ? $murid->fresh()->tempatPkl->nama_perusahaan : 'Belum Ditempatkan';

        AuditLogService::log(
            "Mengubah plotting PKL murid: {$murid->user->name}",
            [
                'nis' => $murid->nis,
                'guru_lama' => $oldGuru,
                'guru_baru' => $newGuru,
                'tempat_pkl_lama' => $oldPkl,
                'tempat_pkl_baru' => $newPkl
            ]
        );

        return redirect()->back()->with('success', "Plotting PKL untuk murid {$murid->user->name} berhasil diperbarui.");
    }

    /**
     * Memperbarui plotting penempatan beberapa siswa sekaligus (bulk).
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|string',
            'guru_id' => 'nullable|exists:gurus,id',
            'tempat_pkl_id' => 'nullable|exists:tempat_pkls,id',
            'tgl_mulai_pkl' => 'required|date',
            'tgl_selesai_pkl' => 'required|date',
        ]);

        $studentIds = array_filter(explode(',', $request->input('student_ids')));

        if (empty($studentIds)) {
            return redirect()->back()->with('error', 'Tidak ada murid yang dipilih.');
        }

        $murids = Murid::whereIn('id', $studentIds)->with('user')->get();
        $updatedCount = 0;

        foreach ($murids as $murid) {
            $murid->update([
                'guru_id' => $request->input('guru_id') ?: null,
                'tempat_pkl_id' => $request->input('tempat_pkl_id') ?: null,
                'tgl_mulai_pkl' => $request->input('tgl_mulai_pkl'),
                'tgl_selesai_pkl' => $request->input('tgl_selesai_pkl'),
            ]);
            $updatedCount++;
        }

        $guruName = $request->input('guru_id') ? Guru::find($request->input('guru_id'))->user->name : 'Belum Ditunjuk';
        $pklName = $request->input('tempat_pkl_id') ? TempatPkl::find($request->input('tempat_pkl_id'))->nama_perusahaan : 'Belum Ditempatkan';

        AuditLogService::log(
            "Melakukan plotting massal untuk {$updatedCount} murid",
            [
                'student_ids' => $studentIds,
                'guru_baru' => $guruName,
                'tempat_pkl_baru' => $pklName,
                'tgl_mulai_pkl' => $request->input('tgl_mulai_pkl'),
                'tgl_selesai_pkl' => $request->input('tgl_selesai_pkl'),
            ]
        );

        return redirect()->back()->with('success', "Plotting massal untuk {$updatedCount} murid berhasil diperbarui ke: {$pklName} & {$guruName}.");
    }

    /**
     * Menghapus/mereset penempatan PKL (plotting) murid.
     */
    public function destroy(Murid $murid)
    {
        $murid->update([
            'guru_id' => null,
            'tempat_pkl_id' => null,
        ]);

        AuditLogService::log(
            "Menghapus plotting PKL murid: {$murid->user->name}",
            [
                'nis' => $murid->nis,
            ]
        );

        return redirect()->back()->with('success', "Plotting PKL untuk murid {$murid->user->name} berhasil dihapus.");
    }
}
