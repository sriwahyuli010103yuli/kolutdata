<?php

namespace Tests\Feature;

use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_admin_applications_page_is_accessible(): void
    {
        $response = $this->get('/admin/applications');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Aplikasi');
        $response->assertSee('SAMATURU');
    }

    public function test_admin_can_create_a_new_application(): void
    {
        $response = $this->post('/admin/applications', [
            'name' => 'Sobat BPS',
            'full_name' => 'Sistem Rekrutmen dan Manajemen Mitra Statistik BPS',
            'pj' => 'Tim Mitra',
            'type' => 'external',
            'sub_group' => 'mitra',
            'link' => 'https://mitra.bps.go.id',
            'badge_color' => '#0284c7',
            'status' => 'active',
        ]);

        $response->assertRedirect('/admin/applications');
        $this->assertDatabaseHas('applications', [
            'name' => 'Sobat BPS',
            'type' => 'external',
            'sub_group' => 'mitra',
        ]);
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
