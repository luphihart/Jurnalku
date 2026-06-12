<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LoginHistory;
use Illuminate\Http\Request;

class LogController extends Controller
{
    /**
     * Tampilkan riwayat Log Aktivitas sistem (Audit & Login) secara terpadu.
     */
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'audit');
        $search = $request->input('search');

        $logs = null;
        $histories = null;

        if ($tab === 'audit') {
            $query = AuditLog::with('user');
            if ($request->filled('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('aktivitas', 'like', "%{$search}%")
                      ->orWhere('role', 'like', "%{$search}%")
                      ->orWhere('ip_address', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%");
                      });
                });
            }
            $logs = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();
        } else {
            $query = LoginHistory::with('user');
            if ($request->filled('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('ip_address', 'like', "%{$search}%")
                      ->orWhere('os', 'like', "%{$search}%")
                      ->orWhere('browser', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%");
                      });
                });
            }
            $histories = $query->orderBy('login_at', 'desc')->paginate(25)->withQueryString();
        }

        return view('admin.logs.index', compact('tab', 'logs', 'histories', 'search'));
    }
}
