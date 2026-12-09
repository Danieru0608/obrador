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
}