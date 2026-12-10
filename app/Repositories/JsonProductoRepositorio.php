<?php

namespace App\Repositories;

use App\Models\Producto;

class JsonProductoRepositorio implements ProductoRepositorio
{
    /** Datos con los que nace el catálogo (los de data.php del RA4). */
    private const INICIALES = [
        ['id' => 1, 'nombre' => 'Mantecados de canela', 'categoria' => 'Mantecado', 'precio' => 4.50, 'stock' => 12, 'peso_g' => 300],
        ['id' => 2, 'nombre' => 'Mantecados de limón', 'categoria' => 'Mantecado', 'precio' => 4.50, 'stock' => 9, 'peso_g' => 300],
        ['id' => 3, 'nombre' => 'Hojaldrinas de cabello de ángel', 'categoria' => 'Hojaldrina', 'precio' => 3.90, 'stock' => 6, 'peso_g' => 250],
        ['id' => 4, 'nombre' => 'Polvorones de almendra', 'categoria' => 'Polvorón', 'precio' => 5.20, 'stock' => 0, 'peso_g' => 350],
        ['id' => 5, 'nombre' => 'Bombones de chocolate negro', 'categoria' => 'Bombón', 'precio' => 8.50, 'stock' => 5, 'peso_g' => 200],
        ['id' => 6, 'nombre' => 'Bombones con licor', 'categoria' => 'Bombón', 'precio' => 11.90, 'stock' => 2, 'peso_g' => 200],
        ['id' => 7, 'nombre' => 'Turrón de Jijona', 'categoria' => 'Turrón', 'precio' => 6.90, 'stock' => 10, 'peso_g' => 250],
        ['id' => 8, 'nombre' => 'Roscos de vino', 'categoria' => 'Rosco', 'precio' => 3.50, 'stock' => 15, 'peso_g' => 400],
    ];

    private string $ruta;

    public function __construct(?string $ruta = null)
    {
        $this->ruta = $ruta ?? storage_path('app/productos.json');
    }

    /** @return array<int, array<string, mixed>> Filas del archivo. */
    private function cargar(): array
    {
        if (! file_exists($this->ruta)) {
            $this->escribirFilas(self::INICIALES);
        }

        return json_decode(file_get_contents($this->ruta), true, 512, JSON_THROW_ON_ERROR);
    }

    /** @param array<int, array<string, mixed>> $filas */
    private function escribirFilas(array $filas): void
    {
        file_put_contents(
            $this->ruta,
            json_encode(array_values($filas), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            LOCK_EX
        );
    }

    /** @param array<int, Producto> $productos */
    private function escribirProductos(array $productos): void
    {
        $filas = array_map(fn (Producto $p) => [
            'id' => $p->id,
            'nombre' => $p->nombre,
            'categoria' => $p->categoria,
            'precio' => $p->precio,
            'stock' => $p->stock,
            'peso_g' => $p->pesoGramos ?? 250,
        ], array_values($productos));

        $this->escribirFilas($filas);
    }

    public function todos(): array
    {
        return array_map(fn (array $fila) => Producto::desdeArray($fila), $this->cargar());
    }

    public function buscar(int $id): ?Producto
    {
        foreach ($this->todos() as $producto) {
            if ($producto->id === $id) {
                return $producto;
            }
        }

        return null;
    }

    public function agotados(): array
    {
        return array_values(array_filter(
            $this->todos(),
            fn (Producto $producto) => $producto->estaAgotado()
        ));
    }

    public function guardar(array $datos): Producto
    {
        $productos = $this->todos();
        $maxId = empty($productos) ? 0 : max(array_map(fn (Producto $p) => $p->id, $productos));

        $nuevo = Producto::desdeArray([
            'id' => $maxId + 1,
            'nombre' => $datos['nombre'],
            'categoria' => $datos['categoria'],
            'precio' => (float) $datos['precio'],
            'stock' => (int) $datos['stock'],
            'peso_g' => (int) ($datos['peso_g'] ?? 250),
        ]);

        $productos[] = $nuevo;
        $this->escribirProductos($productos);

        return $nuevo;
    }

    public function actualizar(int $id, array $datos): bool
    {
        $productos = $this->todos();
        $encontrado = false;

        foreach ($productos as $i => $p) {
            if ($p->id === $id) {
                $productos[$i] = Producto::desdeArray([
                    'id' => $id,
                    'nombre' => $datos['nombre'],
                    'categoria' => $datos['categoria'],
                    'precio' => (float) $datos['precio'],
                    'stock' => (int) $datos['stock'],
                    'peso_g' => (int) ($datos['peso_g'] ?? $p->pesoGramos ?? 250),
                ]);
                $encontrado = true;
                break;
            }
        }

        if ($encontrado) {
            $this->escribirProductos($productos);
        }

        return $encontrado;
    }

    public function eliminar(int $id): bool
    {
        $productos = $this->todos();
        $filtrados = array_filter($productos, fn (Producto $p) => $p->id !== $id);

        if (count($filtrados) === count($productos)) {
            return false;
        }

        $this->escribirProductos($filtrados);

        return true;
    }
}