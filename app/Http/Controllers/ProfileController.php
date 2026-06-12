<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\ImageService;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Tampilkan formulir edit profil saya.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui profil pengguna (Nama, Email, HP, Avatar).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $oldData = $user->only(['name', 'email', 'phone', 'avatar']);

        // Mengolah unggahan foto profil (avatar)
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama dari storage jika ada
            if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
                Storage::delete('public/' . $user->avatar);
            }

            // Simpan avatar baru terkompresi
            $savedPath = $this->imageService->processAvatar($request->file('avatar'));
            $user->avatar = $savedPath;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Catat ke Audit Log
        AuditLogService::log(
            "Memperbarui Profil Saya", 
            [
                'sebelum' => $oldData, 
                'sesudah' => $user->only(['name', 'email', 'phone', 'avatar'])
            ]
        );

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
}
