<?php

namespace Tests\Feature;

use App\Models\LoginCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginDosPasosTest extends TestCase
{
    use RefreshDatabase;

    // Valida que una contraseña incorrecta muestre error y no deje al usuario dentro
    public function test_login_con_contrasena_incorrecta_muestra_error(): void
    {
        $usuario = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->post('/login', [
            'email' => $usuario->email,
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // Valida que un correo que no existe muestre el mismo error genérico
    public function test_login_con_correo_inexistente_muestra_error(): void
    {
        $this->post('/login', [
            'email' => 'correo@incorrecto.com',
            'password' => 'incorrecto',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // Valida el paso 1: con credenciales correctas se guarda un código y se pide el segundo paso
    public function test_credenciales_correctas_generan_codigo_y_piden_verificacion(): void
    {
        $usuario = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->post('/login', [
            'email' => $usuario->email,
            'password' => 'password',
        ])->assertRedirect(route('two-factor.show'))
            ->assertSessionHas('2fa:user_id', $usuario->id);

        $this->assertDatabaseHas('login_codes', ['user_id' => $usuario->id]);
        $this->assertGuest();
    }

    // Valida el paso 2: un código incorrecto no inicia sesión
    public function test_codigo_incorrecto_no_inicia_sesion(): void
    {
        $usuario = $this->usuarioConCodigo('123456');

        $this->withSession(['2fa:user_id' => $usuario->id])
            ->post('/two-factor', ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

     // Valida el paso 2: un código vacío no inicia sesión
    public function test_codigo_vacio_no_inicia_sesion(): void
    {
        $usuario = $this->usuarioConCodigo('123456');

        $this->withSession(['2fa:user_id' => $usuario->id])
            ->post('/two-factor', ['code' => ''])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

        // Valida el paso 2: un código con formato incorrecto no inicia sesión
    public function test_codigo_con_formato_incorrecto_no_inicia_sesion(): void
    {
        $usuario = $this->usuarioConCodigo('123456');

        $this->withSession(['2fa:user_id' => $usuario->id])
            ->post('/two-factor', ['code' => '12345'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    // Valida que un código vencido (más de 5 minutos) sea rechazado aunque sea el correcto
    public function test_codigo_expirado_no_inicia_sesion(): void
    {
        $usuario = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        LoginCode::create([
            'user_id' => $usuario->id,
            'code' => Hash::make('123456'),
            'expires_at' => now()->subMinute(),
        ]);

        $this->withSession(['2fa:user_id' => $usuario->id])
            ->post('/two-factor', ['code' => '123456'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    // Valida el paso 2 completo: el código correcto inicia sesión y el código se borra
    public function test_codigo_correcto_inicia_sesion_y_se_elimina(): void
    {
        $usuario = $this->usuarioConCodigo('123456');

        $this->withSession(['2fa:user_id' => $usuario->id])
            ->post('/two-factor', ['code' => '123456'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($usuario);
        $this->assertDatabaseMissing('login_codes', ['user_id' => $usuario->id]);
    }

    private function usuarioConCodigo(string $codigo): User
    {
        $usuario = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        LoginCode::create([
            'user_id' => $usuario->id,
            'code' => Hash::make($codigo),
            'expires_at' => now()->addMinutes(5),
        ]);

        return $usuario;
    }

  public function test_login_sin_contraseña_muestra_error(): void
{
    $this->post('/login', ['email' => ''])
        ->assertSessionHasErrors('password');
}
    
}
