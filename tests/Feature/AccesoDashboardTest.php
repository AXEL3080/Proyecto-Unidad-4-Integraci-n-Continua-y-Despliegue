<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesoDashboardTest extends TestCase
{
    use RefreshDatabase;

    // Valida que el dashboard exija sesión: un visitante es enviado al login
    public function test_dashboard_requiere_autenticacion(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    // Valida que un cliente autenticado reciba 403 (la policy viewDashboard solo permite al administrador)
    public function test_cliente_recibe_403_en_dashboard(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($cliente)->get('/dashboard')->assertStatus(403);
    }

    // Valida que el administrador sí pueda ver el dashboard
    public function test_administrador_puede_ver_dashboard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
    }

        // Valida que el administrador vea su nombre en el dashboard
    public function test_admin_ve_su_nombre_en_dashboard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'name' => 'Administrador']);

        $this->actingAs($admin)->get('/dashboard')->assertSee('Administrador');
    }
}
