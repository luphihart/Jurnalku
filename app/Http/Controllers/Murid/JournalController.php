<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJournalRequest;
use App\Http\Requests\UpdateJournalRequest;
use App\Models\Jurnal;
use App\Services\JournalService;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JournalController extends Controller
{
    protected JournalService $journalService;
    protected ExportService $exportService;

    public function __construct(JournalService $journalService, ExportService $exportService)
    {
        $this->journalService = $journalService;
        $this->exportService = $exportService;
    }

    /**
     * Menampilkan daftar jurnal murid bersangkutan.
     */
    public function index(Request $request)
    {
        $murid = Auth::user()->murid;

        $query = Jurnal::where('murid_id', $murid->id);

        // Global Search (Pencarian deskripsi, tanggal, atau kendala)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('deskripsi_kegiatan', 'like', "%{$search}%")
                  ->orWhere('kendala', 'like', "%{$search}%")
                  ->orWhere('tanggal_kegiatan', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status_jurnal', $request->input('status'));
        }

        $jurnals = $query->orderBy('tanggal_kegiatan', 'desc')->paginate(10);

        return view('murid.journal.index', compact('jurnals'));
    }

    /**
     * Tampilan form tambah jurnal.
     */
    public function create()
    {
        return view('murid.journal.create');
    }

    /**
     * Menyimpan jurnal harian murid.
     */
    public function store(StoreJournalRequest $request)
    {
        $murid = Auth::user()->murid;
        $this->journalService->storeJournal($murid, $request->validated(), $request->file('photos'));

        return redirect()->route('murid.journal.index')->with('success', 'Jurnal harian berhasil ditambahkan.');
    }

    /**
     * Menampilkan rincian jurnal.
     */
    public function show(Jurnal $journal)
    {
        $this->authorizeJournal($journal);
        $journal->load('fotos');

        return view('murid.journal.show', ['jurnal' => $journal]);
    }

    /**
     * Tampilan form edit jurnal.
     */
    public function edit(Jurnal $journal)
    {
        $this->authorizeJournal($journal);

        if ($journal->status_jurnal === 'disetujui') {
            return redirect()->route('murid.journal.index')->with('error', 'Jurnal yang telah disetujui tidak dapat diubah.');
        }

        $journal->load('fotos');
        return view('murid.journal.edit', ['jurnal' => $journal]);
    }

    /**
     * Memperbarui data jurnal.
     */
    public function update(UpdateJournalRequest $request, Jurnal $journal)
    {
        $this->authorizeJournal($journal);

        $this->journalService->updateJournal(
            $journal,
            $request->validated(),
            $request->file('new_photos') ?? [],
            $request->input('deleted_photos') ?? []
        );

        return redirect()->route('murid.journal.index')->with('success', 'Jurnal harian berhasil diperbarui.');
    }

    /**
     * Ekspor seluruh jurnal ke berkas PDF.
     */
    public function exportPdf()
    {
        $murid = Auth::user()->murid;
        return $this->exportService->exportStudentJournalPdf($murid);
    }

    /**
     * Memastikan murid hanya mengakses jurnal miliknya sendiri.
     */
    protected function authorizeJournal(Jurnal $journal): void
    {
        if ($journal->murid_id !== Auth::user()->murid->id) {
            abort(403, 'Anda tidak memiliki akses ke jurnal ini.');
        }
    }
}
