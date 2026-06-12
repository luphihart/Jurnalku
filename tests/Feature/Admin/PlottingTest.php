<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Guru;
use App\Models\Murid;
use App\Models\TempatPkl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlottingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_plotting_page(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin/plotting');

        $response->assertOk();
    }

    public function test_non_admin_cannot_access_plotting_page(): void
    {
        $user = User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin/plotting');

        $response->assertStatus(403);
    }

    public function test_admin_can_update_student_plotting(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $teacherUser = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        $guru = Guru::create([
            'user_id' => $teacherUser->id,
            'nip' => '1234567890',
        ]);

        $tempatPkl = TempatPkl::create([
            'nama_perusahaan' => 'PT Test Industry',
            'bidang_usaha' => 'Tech',
            'alamat' => 'Jl. Test No. 1',
            'nama_pembimbing' => 'Supervisor',
            'nomor_hp_pembimbing' => '081234567',
        ]);

        $studentUser = User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $murid = Murid::create([
            'user_id' => $studentUser->id,
            'nis' => '111222',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'RPL',
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'belum',
        ]);

        $response = $this->actingAs($admin)->put("/admin/plotting/{$murid->id}", [
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('murids', [
            'id' => $murid->id,
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
        ]);
    }

    public function test_admin_can_bulk_plot_students(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $teacherUser = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        $guru = Guru::create([
            'user_id' => $teacherUser->id,
            'nip' => '1234567890',
        ]);

        $tempatPkl = TempatPkl::create([
            'nama_perusahaan' => 'PT Test Industry',
            'bidang_usaha' => 'Tech',
            'alamat' => 'Jl. Test No. 1',
            'nama_pembimbing' => 'Supervisor',
            'nomor_hp_pembimbing' => '081234567',
        ]);

        $studentUser1 = User::create([
            'name' => 'Student One',
            'email' => 'student1@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $murid1 = Murid::create([
            'user_id' => $studentUser1->id,
            'nis' => '111222',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'RPL',
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'belum',
        ]);

        $studentUser2 = User::create([
            'name' => 'Student Two',
            'email' => 'student2@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $murid2 = Murid::create([
            'user_id' => $studentUser2->id,
            'nis' => '333444',
            'kelas' => 'XII RPL 2',
            'jurusan' => 'RPL',
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'belum',
        ]);

        $response = $this->actingAs($admin)->post('/admin/plotting/bulk', [
            'student_ids' => "{$murid1->id},{$murid2->id}",
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('murids', [
            'id' => $murid1->id,
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
        ]);

        $this->assertDatabaseHas('murids', [
            'id' => $murid2->id,
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
        ]);
    }

    public function test_admin_can_delete_student_plotting(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $teacherUser = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        $guru = Guru::create([
            'user_id' => $teacherUser->id,
            'nip' => '1234567890',
        ]);

        $tempatPkl = TempatPkl::create([
            'nama_perusahaan' => 'PT Test Industry',
            'bidang_usaha' => 'Tech',
            'alamat' => 'Jl. Test No. 1',
            'nama_pembimbing' => 'Supervisor',
            'nomor_hp_pembimbing' => '081234567',
        ]);

        $studentUser = User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $murid = Murid::create([
            'user_id' => $studentUser->id,
            'nis' => '111222',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'RPL',
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'belum',
        ]);

        $response = $this->actingAs($admin)->delete("/admin/plotting/{$murid->id}");

        $response->assertRedirect();
        
        $this->assertDatabaseHas('murids', [
            'id' => $murid->id,
            'guru_id' => null,
            'tempat_pkl_id' => null,
        ]);
    }

    public function test_admin_can_search_plotting_by_student_or_company_or_teacher(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $teacherUser = User::create([
            'name' => 'Budi Guru',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        $guru = Guru::create([
            'user_id' => $teacherUser->id,
            'nip' => '1234567890',
        ]);

        $tempatPkl = TempatPkl::create([
            'nama_perusahaan' => 'CV Abadi Tech',
            'bidang_usaha' => 'Tech',
            'alamat' => 'Jl. Test No. 1',
            'nama_pembimbing' => 'Supervisor',
            'nomor_hp_pembimbing' => '081234567',
        ]);

        $studentUser = User::create([
            'name' => 'Ahmad Murid',
            'email' => 'ahmad@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $murid = Murid::create([
            'user_id' => $studentUser->id,
            'nis' => '999999',
            'kelas' => 'XII RPL 1',
            'jurusan' => 'RPL',
            'guru_id' => $guru->id,
            'tempat_pkl_id' => $tempatPkl->id,
            'tgl_mulai_pkl' => '2026-06-01',
            'tgl_selesai_pkl' => '2026-11-30',
            'status_pkl' => 'belum',
        ]);

        // Search by student name
        $response = $this->actingAs($admin)->get('/admin/plotting?search=Ahmad');
        $response->assertOk();
        $response->assertSee('Ahmad Murid');

        // Search by company name
        $response = $this->actingAs($admin)->get('/admin/plotting?search=Abadi');
        $response->assertOk();
        $response->assertSee('CV Abadi Tech');

        // Search by teacher name
        $response = $this->actingAs($admin)->get('/admin/plotting?search=Budi');
        $response->assertOk();
        $response->assertSee('Budi Guru');
    }
}
