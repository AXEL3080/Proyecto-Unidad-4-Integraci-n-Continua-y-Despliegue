<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de creación de productos y sus permisos por rol.
 */
class CrearProductoTest extends TestCase
{
    use RefreshDatabase;

    // Valida que un cliente cree un producto y que quede guardado en la base de datos
    public function test_cliente_crea_producto_y_se_guarda_en_base_de_datos(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $categoria = Category::create(['name' => 'Electrónica']);

        $this->actingAs($cliente)->post('/products', [
            'name' => 'Teclado',
            'description' => 'Teclado mecánico',
            'price' => 500,
            'stock' => 10,
            'categories' => [$categoria->id],
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Teclado',
            'user_id' => $cliente->id,
        ]);
    }

    // Valida que el formulario rechace un producto sin categoría y no lo guarde
    public function test_producto_sin_categoria_no_se_guarda(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($cliente)->post('/products', [
            'name' => 'Teclado',
            'price' => 500,
            'stock' => 10,
            'categories' => [],
        ])->assertSessionHasErrors('categories');

        $this->assertDatabaseMissing('products', ['name' => 'Teclado']);
    }

    // Valida que un gerente no pueda crear productos (solo los clientes/vendedores)
    public function test_gerente_no_puede_crear_productos(): void
    {
        $gerente = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $categoria = Category::create(['name' => 'Hogar']);

        $this->actingAs($gerente)->post('/products', [
            'name' => 'Lámpara',
            'price' => 300,
            'stock' => 5,
            'categories' => [$categoria->id],
        ])->assertStatus(403);

        $this->assertDatabaseMissing('products', ['name' => 'Lámpara']);
    }

    // Valida que un administrador no pueda crear productos (solo los clientes pueden)
    public function test_administrador_no_puede_crear_productos(): void
    {
        $administrador = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $categoria = Category::create(['name' => 'Hogar']);

        $this->actingAs($administrador)->post('/products', [
            'name' => 'Lámpara',
            'price' => 300,
            'stock' => 5,
            'categories' => [$categoria->id],
        ])->assertStatus(403);

        $this->assertDatabaseMissing('products', ['name' => 'Lámpara']);
    }

    // Valida que un producto sin nombre no se guarde
    public function test_producto_sin_nombre_no_se_guarda(): void
    {
        $cliente = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $categoria = Category::create(['name' => 'Deportes']);

        $this->actingAs($cliente)->post('/products', [
            'name' => '',
            'price' => 500,
            'stock' => 10,
            'categories' => [$categoria->id],
        ])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('products', 0);
    }
}
