<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class RumahBesarBpsPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_portal_home_displays_rumah_inovasi_and_standard_grid(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Rumah Inovasi');
        $response->assertSee('BPS Kabupaten Kolaka Utara');
        $response->assertSee('id="standardGridView"', false);
        $response->assertSee('SAMATURU');
        $response->assertSee('SITRALIS');
        $response->assertSee('SIMPLE');
        $response->assertSee('Sistem Informasi Manajemen Pendataan Lapangan Secara Elektronik');
        $response->assertSee('Desa Madani');
        $response->assertSee('Perpustakaan Online BPS');
        $response->assertSee('Silastik');
        $response->assertSee('Romantik');
        $response->assertSee('SOBAT BPS');
        $response->assertSee('SIUL');
        $response->assertSee('LAKU');
    }

    public function test_portal_external_view_displays_hierarchical_sketch_layout(): void
    {
        $response = $this->get('/?type=external');

        $response->assertStatus(200);
        $response->assertSee('id="externalFlowView"', false);
        $response->assertSee('Pelayanan Statistik Terpadu (PST)');
        $response->assertSee('Layanan Utama PST Kolaka Utara (SIUL & LAKU)', false);
        $response->assertSee('Pembinaan Statistik Sektoral');
        $response->assertSee('Layanan Mitra Statistik');
        $response->assertSee('SIUL');
        $response->assertSee('LAKU');
        $response->assertSee('SAMATURU');
        $response->assertSee('Desa Madani');
        $response->assertSee('SIMPLE');
        $response->assertSee('SOBAT BPS');
    }

    public function test_portal_can_filter_by_type_and_sub_group(): void
    {
        $responseInternal = $this->get('/?type=internal');
        $responseInternal->assertStatus(200);
        $responseInternal->assertSee('SITRALIS');

        $responseExternal = $this->get('/?type=external');
        $responseExternal->assertStatus(200);
        $responseExternal->assertSee('SAMATURU');
        $responseExternal->assertSee('Pelayanan Statistik Terpadu (PST)');

        $responsePst = $this->get('/?type=external&group=pst');
        $responsePst->assertStatus(200);
        $responsePst->assertSee('SIUL');
        $responsePst->assertSee('Perpustakaan Online BPS');

        $responseMitra = $this->get('/?type=external&group=mitra');
        $responseMitra->assertStatus(200);
        $responseMitra->assertSee('SIMPLE');
        $responseMitra->assertSee('SOBAT BPS');
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_applications(): void
    {
        $response = $this->get('/admin/applications');

        $response->assertRedirect('/login');
    }

    public function test_super_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login Super Admin');

        $loginResponse = $this->post('/login', [
            'login' => 'admin@bpskolut.go.id',
            'password' => 'adminbps7408',
        ]);

        $loginResponse->assertRedirect('/admin/applications');
        $this->assertAuthenticated();
    }

    public function test_super_admin_can_access_admin_panel_and_create_application(): void
    {
        $user = User::first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->get('/admin/applications');
        $response->assertStatus(200);
        $response->assertSee('Manajemen Aplikasi & Inovasi BPS', false);
        $response->assertSee('SAMATURU');

        $createResponse = $this->actingAs($user)->post('/admin/applications', [
            'name' => 'Sobat BPS',
            'full_name' => 'Sistem Rekrutmen dan Manajemen Mitra Statistik BPS',
            'pj' => 'Tim Mitra',
            'type' => 'external',
            'sub_group' => 'mitra',
            'link' => 'https://mitra.bps.go.id',
            'badge_color' => '#0284c7',
            'status' => 'active',
        ]);

        $createResponse->assertRedirect('/admin/applications');
        $this->assertDatabaseHas('applications', [
            'name' => 'Sobat BPS',
            'type' => 'external',
            'sub_group' => 'mitra',
        ]);
    }

    public function test_super_admin_can_create_application_with_logo_upload(): void
    {
        $user = User::first();
        $this->assertNotNull($user);

        $fakeLogo = UploadedFile::fake()->image('test_logo.png', 100, 100);

        $response = $this->actingAs($user)->post('/admin/applications', [
            'name' => 'Web Baru Kolut',
            'full_name' => 'Website Baru Statistik Kolaka Utara',
            'pj' => 'Tim TI',
            'type' => 'internal',
            'link' => 'https://example.com',
            'badge_color' => '#10b981',
            'status' => 'active',
            'logo' => $fakeLogo,
        ]);

        $response->assertRedirect('/admin/applications');

        $app = Application::where('name', 'Web Baru Kolut')->first();
        $this->assertNotNull($app);
        $this->assertNotNull($app->icon_image);
        $this->assertStringStartsWith('images/apps/uploads/', $app->icon_image);
        $this->assertTrue(File::exists(public_path($app->icon_image)));

        // Clean up test file from disk
        if ($app->icon_image && File::exists(public_path($app->icon_image))) {
            File::delete(public_path($app->icon_image));
        }
    }

    public function test_super_admin_can_update_application_and_remove_logo(): void
    {
        $user = User::first();
        $this->assertNotNull($user);

        $fakeLogo = UploadedFile::fake()->image('temporary_logo.png', 100, 100);

        $this->actingAs($user)->post('/admin/applications', [
            'name' => 'App With Logo',
            'full_name' => 'App With Logo Example',
            'type' => 'internal',
            'badge_color' => '#6366f1',
            'status' => 'active',
            'logo' => $fakeLogo,
        ]);

        $app = Application::where('name', 'App With Logo')->first();
        $this->assertNotNull($app);
        $this->assertNotNull($app->icon_image);
        $uploadedFilePath = public_path($app->icon_image);
        $this->assertTrue(File::exists($uploadedFilePath));

        // Update and remove logo
        $updateResponse = $this->actingAs($user)->put("/admin/applications/{$app->id}", [
            'name' => 'App With Logo',
            'full_name' => 'App With Logo Example Updated',
            'type' => 'internal',
            'badge_color' => '#6366f1',
            'status' => 'active',
            'remove_logo' => '1',
        ]);

        $updateResponse->assertRedirect('/admin/applications');
        $this->assertNull($app->fresh()->icon_image);
        $this->assertFalse(File::exists($uploadedFilePath));
    }

    public function test_super_admin_can_logout(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_portal_track_click_increments_counter_and_redirects(): void
    {
        $app = Application::where('status', 'active')->whereNotNull('link')->where('link', '!=', '#')->first();
        $this->assertNotNull($app);

        $initialClicks = $app->click_count;

        $response = $this->get("/app/{$app->id}/go");

        $response->assertRedirect($app->link);
        $this->assertEquals($initialClicks + 1, $app->fresh()->click_count);
    }
}
