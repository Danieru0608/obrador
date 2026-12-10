<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct(private ProductoRepositorio $productos)
    {
    }

    public function index()
    {
        return view('admin.productos.index', ['productos' => $this->productos->todos()]);
    }

    public function create()
    {
        return view('admin.productos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $this->productos->guardar($datos);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto creado correctamente.');
    }

    public function edit(int $id)
    {
        $producto = $this->productos->buscar($id);
        abort_if($producto === null, 404);

        return view('admin.productos.edit', ['producto' => $producto]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $this->validar($request);
        abort_unless($this->productos->actualizar($id, $datos), 404);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(int $id): RedirectResponse
    {
        abort_unless($this->productos->eliminar($id), 404);

        return redirect()->route('admin.productos.index')->with('ok', 'Producto eliminado.');
    }

    /** @return array{nombre: string, categoria: string, precio: float, stock: int} */
    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'categoria' => ['required', 'string', 'max:50'],
            'precio' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);
    }
}