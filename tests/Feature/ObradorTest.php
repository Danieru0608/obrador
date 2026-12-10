<?php

namespace Tests\Feature;

use Tests\TestCase;

class ObradorTest extends TestCase
{
    public function test_catalogo_y_agotados_cargan_correctamente(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Mantecados de canela');
        $this->get('/agotados')->assertStatus(200)->assertSee('Polvorones de almendra');
    }

    public function test_control_de_acceso_por_rol_en_admin(): void
    {
        // Sin sesión redirige al login
        $this->get('/admin')->assertRedirect('/login');

        // Con rol customer devuelve 403
        $this->withSession(['usuario' => ['email' => 'cliente@obrador.test', 'nombre' => 'Cliente', 'rol' => 'customer']])
            ->get('/admin')
            ->assertStatus(403);

        // Con rol admin accede correctamente
        $this->withSession(['usuario' => ['email' => 'admin@obrador.test', 'nombre' => 'Admin', 'rol' => 'admin']])
            ->get('/admin')
            ->assertStatus(200);
    }
}