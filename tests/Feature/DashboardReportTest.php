<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_bisa_dibuka_setelah_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_halaman_laporan_bisa_dibuka(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/reports')
            ->assertOk();
    }

    public function test_laporan_pdf_bisa_diunduh(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/reports/download');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_laporan_pdf_tidak_bisa_diunduh_tanpa_login(): void
    {
        $this->get('/reports/download')->assertRedirect('/login');
    }
}
