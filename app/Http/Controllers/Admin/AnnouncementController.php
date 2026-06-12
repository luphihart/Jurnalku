<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\User;
use App\Models\Murid;
use App\Notifications\AnnouncementCreatedNotification;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    /**
     * Tampilkan daftar pengumuman PKL.
     */
    public function index()
    {
        $announcements = Announcement::orderBy('published_at', 'desc')->paginate(10);
        
        // Ambil opsi kelas unik untuk target filter
        $kelases = Murid::select('kelas')->distinct()->pluck('kelas');

        return view('admin.announcement.index', compact('announcements', 'kelases'));
    }

    /**
     * Menyimpan pengumuman baru dan mengirimkan notifikasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_role' => 'required|in:semua,guru,murid',
            'target_kelas' => 'nullable|string',
            'published_at' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $announcement = Announcement::create($validated);

            // Cari target user penerima notifikasi
            $query = User::where('is_active', true);

            if ($validated['target_role'] === 'guru') {
                $query->where('role', 'guru');
            } elseif ($validated['target_role'] === 'murid') {
                $query->where('role', 'murid');
                if (!empty($validated['target_kelas'])) {
                    $query->whereHas('murid', function ($mq) use ($validated) {
                        $mq->where('kelas', $validated['target_kelas']);
                    });
                }
            }

            $users = $query->get();

            // Kirim notifikasi database ke masing-masing user target
            foreach ($users as $user) {
                $user->notify(new AnnouncementCreatedNotification($announcement));
            }

            AuditLogService::log("Membuat Pengumuman PKL Baru: {$validated['title']}", ['announcement_id' => $announcement->id]);
        });

        return redirect()->back()->with('success', 'Pengumuman berhasil diterbitkan dan didistribusikan.');
    }

    /**
     * Memperbarui data pengumuman.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_role' => 'required|in:semua,guru,murid',
            'target_kelas' => 'nullable|string',
            'published_at' => 'required|date',
        ]);

        $announcement->update($validated);

        AuditLogService::log("Memperbarui Pengumuman PKL ID: {$announcement->id}");

        return redirect()->back()->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Menghapus pengumuman.
     */
    public function destroy(Announcement $announcement)
    {
        $title = $announcement->title;
        $announcement->delete();

        AuditLogService::log("Menghapus Pengumuman PKL: {$title}");

        return redirect()->back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
