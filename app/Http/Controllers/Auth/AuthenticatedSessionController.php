<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\LoginHistory;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani proses login pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // 1. Simpan riwayat login ke basis data
        $userAgent = $request->header('User-Agent', '');
        LoginHistory::create([
            'user_id' => $user->id,
            'login_at' => now(),
            'ip_address' => $request->ip() ?? '127.0.0.1',
            'user_agent' => substr($userAgent, 0, 255),
            'os' => AuditLogService::getOS($userAgent),
            'browser' => AuditLogService::getBrowser($userAgent),
        ]);

        // 2. Catat ke Audit Log
        AuditLogService::log("User berhasil Login");

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Menangani proses logout pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            // 1. Catat ke Audit Log
            AuditLogService::log("User berhasil Logout");

            // 2. Perbarui riwayat login (catat waktu logout_at)
            $latestLogin = LoginHistory::where('user_id', $user->id)
                ->whereNull('logout_at')
                ->orderBy('login_at', 'desc')
                ->first();

            if ($latestLogin) {
                $latestLogin->update([
                    'logout_at' => now(),
                ]);
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
