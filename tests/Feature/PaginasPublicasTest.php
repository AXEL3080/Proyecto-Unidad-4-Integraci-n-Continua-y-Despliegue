<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginasPublicasTest extends TestCase
{
    use RefreshDatabase;

    // Valida que la pantalla de inicio de sesión esté disponible para visitantes
    public function test_pagina_de_login_responde_correctamente(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    // Valida que un visitante sin sesión no vea la página principal y sea enviado al login
    public function test_pagina_principal_redirige_al_login_sin_sesion(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    // Valida que un usuario autenticado sí pueda entrar a la página principal
    public function test_pagina_principal_responde_correctamente_con_sesion(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($cliente)->get('/')->assertStatus(200);
    }

    // Valida que el login muestre el campo de correo
    public function test_login_muestra_campo_de_correo(): void
    {
        $this->get('/login')->assertSee('Correo');
    }

    // Valida que el login muestre el botón para continuar
    public function test_login_muestra_boton_continuar(): void
    {
        $this->get('/login')->assertSee('Continuar');
    }
}
