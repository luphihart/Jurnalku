<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class GurusImport implements ToModel, WithHeadingRow
{
    /**
     * Membuat model dari data baris Excel.
     *
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Pastikan kolom penting tidak kosong
        if (empty($row['nip']) || empty($row['nama']) || empty($row['email'])) {
            return null;
        }

        // Cek apakah email sudah terdaftar
        $userExists = User::where('email', $row['email'])->exists();
        if ($userExists) {
            return null;
        }

        // Cek apakah NIP sudah terdaftar
        $guruExists = Guru::where('nip', $row['nip'])->exists();
        if ($guruExists) {
            return null;
        }

        // 1. Buat User utama
        $user = User::create([
            'name' => $row['nama'],
            'email' => $row['email'],
            'phone' => $row['nomor_hp'] ?? null,
            'password' => Hash::make($row['nip']), // Default password adalah NIP guru
            'role' => 'guru',
            'is_active' => true,
        ]);

        // 2. Buat profil Guru terhubung
        return new Guru([
            'user_id' => $user->id,
            'nip' => $row['nip'],
        ]);
    }
}
