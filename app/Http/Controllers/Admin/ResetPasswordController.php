<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    /**
     * Menampilkan daftar pengguna yang password atau statusnya dapat di-manage.
     */
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['guru', 'murid'])->with(['guru', 'murid']);

        // Pencarian (Nama atau email)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter role
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->paginate(20);
        return view('admin.reset_password.index', compact('users'));
    }

    /**
     * Mereset password pengguna.
     */
    public function reset(Request $request, User $user)
    {
        $request->validate([
            'method' => 'required|in:auto,manual',
            'password' => 'required_if:method,manual|nullable|string|min:8|regex:/[a-zA-Z]/|regex:/[0-9]/',
        ], [
            'password.required_if' => 'Password baru wajib diisi jika menggunakan metode input manual.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.regex' => 'Password harus mengandung kombinasi huruf dan angka.',
        ]);

        $newPassword = '';

        if ($request->input('method') === 'auto') {
            // Membuat password acak alfanumerik (huruf kecil + angka) sepanjang 8 karakter
            $newPassword = strtolower(Str::random(4)) . rand(1000, 9999);
        } else {
            $newPassword = $request->input('password');
        }

        // Perbarui password user
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        // Simpan log audit
        AuditLogService::log(
            "Mereset password untuk user {$user->name} (Role: {$user->role}, Email: {$user->email})",
            ['user_id' => $user->id, 'metode' => $request->input('method')]
        );

        return redirect()->back()->with('success', 'Password user ' . $user->name . ' berhasil di-reset menjadi: ' . $newPassword);
    }

    /**
     * Mengubah status aktif/nonaktif akun pengguna.
     */
    public function toggleStatus(User $user)
    {
        // Cegah admin menonaktifkan dirinya sendiri
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $statusStr = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        // Simpan log audit
        AuditLogService::log("Mengubah status akun user {$user->name} menjadi {$statusStr}");

        return redirect()->back()->with('success', 'Status akun ' . $user->name . ' berhasil ' . $statusStr . '.');
    }
}
