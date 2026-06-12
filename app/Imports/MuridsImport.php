<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Murid;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class MuridsImport implements ToModel, WithHeadingRow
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
        if (empty($row['nis']) || empty($row['nama']) || empty($row['email']) || empty($row['kelas']) || empty($row['jurusan'])) {
            return null;
        }

        // Cek apakah email sudah terdaftar
        $userExists = User::where('email', $row['email'])->exists();
        if ($userExists) {
            return null;
        }

        // Cek apakah NIS sudah terdaftar
        $muridExists = Murid::where('nis', $row['nis'])->exists();
        if ($muridExists) {
            return null;
        }

        // Parse tanggal mulai dan selesai PKL
        $tglMulai = !empty($row['tanggal_mulai_pkl']) ? Carbon::parse($row['tanggal_mulai_pkl'])->format('Y-m-d') : now()->format('Y-m-d');
        $tglSelesai = !empty($row['tanggal_selesai_pkl']) ? Carbon::parse($row['tanggal_selesai_pkl'])->format('Y-m-d') : now()->addMonths(6)->format('Y-m-d');

        // 1. Buat User utama
        $user = User::create([
            'name' => $row['nama'],
            'email' => $row['email'],
            'phone' => $row['nomor_hp'] ?? null,
            'password' => Hash::make($row['nis']), // Default password adalah NIS murid
            'role' => 'murid',
            'is_active' => true,
        ]);

        // 2. Buat profil Murid terhubung
        return new Murid([
            'user_id' => $user->id,
            'nis' => $row['nis'],
            'kelas' => $row['kelas'],
            'jurusan' => $row['jurusan'],
            'tgl_mulai_pkl' => $tglMulai,
            'tgl_selesai_pkl' => $tglSelesai,
            'status_pkl' => 'aktif', // Default langsung aktif ketika terdaftar
        ]);
    }
}
