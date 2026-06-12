<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jurnal;
use App\Services\JournalService;
use App\Services\ExportService;
use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    protected JournalService $journalService;
    protected ExportService $exportService;

    public function __construct(JournalService $journalService, ExportService $exportService)
    {
        $this->journalService = $journalService;
        $this->exportService = $exportService;
    }

    /**
     * Tampilan daftar jurnal murid bimbingan.
     */
    public function index(Request $request)
    {
        $guru = Auth::user()->guru;
        
        // Ambil murid yang dibimbing oleh guru ini
        $muridIds = $guru->murids()->pluck('id');

        $query = Jurnal::whereIn('murid_id', $muridIds)->with(['murid.user', 'fotos']);

        // Search (Pencarian nama murid, NIS, deskripsi jurnal)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('murid.user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('murid', function ($mq) use ($search) {
                    $mq->where('nis', 'like', "%{$search}%");
                })
                ->orWhere('deskripsi_kegiatan', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status_jurnal', $request->input('status'));
        } else {
            // Default: tampilkan yang menunggu review terlebih dahulu
            $query->orderByRaw("FIELD(status_jurnal, 'menunggu', 'disetujui') ASC");
        }

        $jurnals = $query->orderBy('tanggal_kegiatan', 'desc')->paginate(15);

        return view('guru.review.index', compact('jurnals'));
    }

    /**
     * Tampilan detail jurnal murid.
     */
    public function show(Jurnal $jurnal)
    {
        $this->authorizeGuruMurid($jurnal);
        $jurnal->load(['murid.user', 'murid.tempatPkl', 'fotos']);

        return view('guru.review.show', compact('jurnal'));
    }

    /**
     * Menyetujui jurnal harian.
     */
    public function approve(Jurnal $jurnal)
    {
        $this->authorizeGuruMurid($jurnal);
        
        $this->journalService->approveJournal($jurnal);

        return redirect()->back()->with('success', 'Jurnal berhasil disetujui.');
    }

    /**
     * Meminta revisi jurnal murid.
     */
    public function revision(Jurnal $jurnal)
    {
        $this->authorizeGuruMurid($jurnal);
        
        $jurnal->update([
            'status_jurnal' => 'revisi',
        ]);

        \App\Services\AuditLogService::log('Meminta revisi jurnal murid', [
            'jurnal_id' => $jurnal->id,
            'murid_name' => $jurnal->murid->user->name,
            'tanggal_jurnal' => $jurnal->tanggal_kegiatan->format('Y-m-d'),
        ]);

        return redirect()->route('guru.review.index')->with('success', 'Jurnal berhasil ditandai untuk revisi.');
    }

    /**
     * Form edit jurnal oleh guru (jika ada kesalahan).
     */
    public function edit(Jurnal $jurnal)
    {
        $this->authorizeGuruMurid($jurnal);
        $jurnal->load('fotos');

        return view('guru.review.edit', compact('jurnal'));
    }

    /**
     * Menyimpan perubahan jurnal oleh guru.
     */
    public function update(Request $request, Jurnal $jurnal)
    {
        $this->authorizeGuruMurid($jurnal);

        $validated = $request->validate([
            'tanggal_kegiatan' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'deskripsi_kegiatan' => 'required|string',
            'kendala' => 'nullable|string',
            'status_jurnal' => 'required|in:menunggu,disetujui',
        ]);

        $this->journalService->updateJournal($jurnal, $validated);

        return redirect()->route('guru.review.show', $jurnal->id)->with('success', 'Jurnal berhasil diperbarui.');
    }

    /**
     * Menghapus jurnal yang salah (Soft Delete).
     */
    public function destroy(Jurnal $jurnal)
    {
        $this->authorizeGuruMurid($jurnal);

        $this->journalService->deleteJournal($jurnal);

        return redirect()->route('guru.review.index')->with('success', 'Jurnal berhasil dihapus (Soft Delete).');
    }

    /**
     * Ekspor seluruh jurnal milik murid bimbingan tertentu dalam format PDF.
     */
    public function exportMuridJournalPdf(Murid $murid)
    {
        $guru = Auth::user()->guru;
        if ($murid->guru_id !== $guru->id) {
            abort(403, 'Akses ditolak. Murid ini tidak berada di bawah bimbingan Anda.');
        }

        return $this->exportService->exportStudentJournalPdf($murid);
    }

    /**
     * Proteksi agar guru hanya dapat meninjau murid bimbingannya sendiri.
     */
    protected function authorizeGuruMurid(Jurnal $jurnal): void
    {
        $guru = Auth::user()->guru;
        if ($jurnal->murid->guru_id !== $guru->id) {
            abort(403, 'Akses ditolak. Murid ini tidak berada di bawah bimbingan Anda.');
        }
    }
}
