<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use App\Models\TempatPkl;
use App\Models\Murid;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin
        User::create([
            'name' => 'Administrator Jurnalku',
            'email' => 'admin@jurnalku.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081122334455',
            'is_active' => true,
        ]);

        // 2. Seed Guru
        $userGuru1 = User::create([
            'name' => 'Drs. H. Ahmad Fauzi, M.Pd.',
            'email' => 'pembimbing1@jurnalku.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'phone' => '081222333444',
            'is_active' => true,
        ]);
        $guru1 = Guru::create([
            'user_id' => $userGuru1->id,
            'nip' => '197503112003121002',
        ]);

        $userGuru2 = User::create([
            'name' => 'Siti Aminah, S.Pd., M.T.',
            'email' => 'pembimbing2@jurnalku.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'phone' => '0812555666777',
            'is_active' => true,
        ]);
        $guru2 = Guru::create([
            'user_id' => $userGuru2->id,
            'nip' => '198208152009042003',
        ]);

        // 3. Seed Tempat PKL
        $pkl1 = TempatPkl::create([
            'nama_perusahaan' => 'PT Solusi Teknologi Nusantara',
            'bidang_usaha' => 'Teknologi Informasi',
            'alamat' => 'Jl. Kemang Raya No. 45, Jakarta Selatan',
            'nama_pembimbing' => 'Budi Hermawan',
            'nomor_hp_pembimbing' => '081234567890',
        ]);

        $pkl2 = TempatPkl::create([
            'nama_perusahaan' => 'CV Creative Media Mandiri',
            'bidang_usaha' => 'Desain Grafis & Percetakan',
            'alamat' => 'Jl. Margonda Raya No. 12, Depok',
            'nama_pembimbing' => 'Dewi Sartika',
            'nomor_hp_pembimbing' => '089876543210',
        ]);

        // 4. Seed Murid
        $userMurid1 = User::create([
            'name' => 'Budi Utomo',
            'email' => 'budi@jurnalku.com',
            'password' => Hash::make('password'),
            'role' => 'murid',
            'phone' => '081311122233',
            'is_active' => true,
        ]);
        Murid::create([
            'user_id' => $userMurid1->id,
            'nis' => '222310101',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'guru_id' => $guru1->id,
            'tempat_pkl_id' => $pkl1->id,
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'aktif',
        ]);

        $userMurid2 = User::create([
            'name' => 'Ani Wijaya',
            'email' => 'ani@jurnalku.com',
            'password' => Hash::make('password'),
            'role' => 'murid',
            'phone' => '081344455566',
            'is_active' => true,
        ]);
        Murid::create([
            'user_id' => $userMurid2->id,
            'nis' => '222310102',
            'kelas' => 'XII RPL 2',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'guru_id' => $guru1->id,
            'tempat_pkl_id' => $pkl1->id,
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'aktif',
        ]);

        $userMurid3 = User::create([
            'name' => 'Citra Lestari',
            'email' => 'citra@jurnalku.com',
            'password' => Hash::make('password'),
            'role' => 'murid',
            'phone' => '081377788899',
            'is_active' => true,
        ]);
        Murid::create([
            'user_id' => $userMurid3->id,
            'nis' => '222310201',
            'kelas' => 'XII MM 1',
            'jurusan' => 'Multimedia',
            'guru_id' => $guru2->id,
            'tempat_pkl_id' => $pkl2->id,
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'aktif',
        ]);
    }
}
