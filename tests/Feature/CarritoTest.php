<?php

namespace Tests\Feature;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use Tests\TestCase;

class CarritoTest extends TestCase
{
    private string $ruta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ruta = sys_get_temp_dir() . '/obrador_carrito_' . uniqid() . '.json';
        $this->app->bind(ProductoRepositorio::class, fn () => new JsonProductoRepositorio($this->ruta));
    }

    protected function tearDown(): void
    {
        @unlink($this->ruta);
        parent::tearDown();
    }

    public function test_anadir_producto_al_carrito_lo_guarda_en_sesion(): void
    {
        $this->post('/carrito/anadir', ['producto_id' => 1, 'cantidad' => 2])
            ->assertRedirect()
            ->assertSessionHas('carrito', [1 => 2]);
    }

    public function test_no_permite_anadir_mas_unidades_que_el_stock(): void
    {
        $this->post('/carrito/anadir', ['producto_id' => 6, 'cantidad' => 99])
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_admin_puede_crear_y_eliminar_producto_en_repositorio_temporal(): void
    {
        $admin = ['email' => 'admin@obrador.test', 'nombre' => 'Admin', 'rol' => 'admin'];

        $this->withSession(['usuario' => $admin])
            ->post('/admin/productos', [
                'nombre' => 'Alfajores de miel',
                'categoria' => 'Alfajor',
                'precio' => 6.50,
                'stock' => 10,
            ])
            ->assertRedirect(route('admin.productos.index'));

        $todos = app(ProductoRepositorio::class)->todos();
        $this->assertCount(9, $todos);

        $ultimoId = end($todos)->id;
        $this->withSession(['usuario' => $admin])
            ->delete("/admin/productos/{$ultimoId}")
            ->assertRedirect(route('admin.productos.index'));

        $this->assertCount(8, app(ProductoRepositorio::class)->todos());
    }
}