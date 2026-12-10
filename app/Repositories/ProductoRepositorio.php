<?php

namespace App\Repositories;

use App\Models\Producto;

interface ProductoRepositorio
{
    /** @return array<int, Producto> */
    public function todos(): array;

    public function buscar(int $id): ?Producto;

    /** @return array<int, Producto> */
    public function agotados(): array;

    /** @param array{nombre: string, categoria: string, precio: float, stock: int} $datos */
    public function guardar(array $datos): Producto;

    /** @param array{nombre: string, categoria: string, precio: float, stock: int} $datos */
    public function actualizar(int $id, array $datos): bool;

    public function eliminar(int $id): bool;
}