<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Setting;
use App\Models\AuditLog;
use App\Models\LoginHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingAndLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_settings_page(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin/settings');

        $response->assertOk();
    }

    public function test_non_admin_cannot_access_settings_page(): void
    {
        $user = User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'murid',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin/settings');

        $response->assertStatus(403);
    }

    public function test_admin_can_update_school_settings(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $logo = UploadedFile::fake()->image('school_logo.png');

        $response = $this->actingAs($admin)->post('/admin/settings', [
            'brand_nama_sekolah' => 'SMK Baru',
            'brand_teks_footer' => 'Copyright SMK Baru',
            'brand_alamat_sekolah' => 'Jl. Baru No. 1',
            'brand_kepala_sekolah' => 'Kepsek Baru',
            'brand_nip_kepala_sekolah' => '1234567890',
            'brand_website' => 'https://smkbaru.sch.id',
            'brand_logo' => $logo,
        ]);

        $response->assertRedirect();
        
        $this->assertEquals('SMK Baru', setting('brand_nama_sekolah'));
        $this->assertEquals('Copyright SMK Baru', setting('brand_teks_footer'));
        $this->assertEquals('Jl. Baru No. 1', setting('brand_alamat_sekolah'));
        $this->assertEquals('Kepsek Baru', setting('brand_kepala_sekolah'));
        $this->assertEquals('1234567890', setting('brand_nip_kepala_sekolah'));
        $this->assertEquals('https://smkbaru.sch.id', setting('brand_website'));
        
        $logoPath = Setting::where('key', 'brand_logo')->value('value');
        $this->assertNotNull($logoPath);
        Storage::disk('public')->assertExists($logoPath);
    }

    public function test_admin_can_access_unified_logs_page(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Access audit tab
        $response = $this->actingAs($admin)->get('/admin/logs?tab=audit');
        $response->assertOk();
        $response->assertViewHas('tab', 'audit');

        // Access login history tab
        $response = $this->actingAs($admin)->get('/admin/logs?tab=login');
        $response->assertOk();
        $response->assertViewHas('tab', 'login');
    }
}
