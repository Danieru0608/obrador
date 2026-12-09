<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function __construct(private ProductoRepositorio $productos)
    {
    }

    public function index()
    {
        $lineas = [];
        $total = 0.0;

        foreach (session('carrito', []) as $id => $cantidad) {
            $producto = $this->productos->buscar((int) $id);
            if ($producto === null) {
                continue; // el producto ya no existe
            }
            $subtotal = $producto->precio * $cantidad;
            $lineas[] = ['producto' => $producto, 'cantidad' => $cantidad, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        return view('carrito.index', compact('lineas', 'total'));
    }

    public function anadir(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'integer'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $producto = $this->productos->buscar((int) $datos['producto_id']);
        if ($producto === null) {
            abort(404);
        }

        $carrito = session('carrito', []);
        $nueva = ($carrito[$producto->id] ?? 0) + $datos['cantidad'];

        if ($nueva > $producto->stock) {
            return back()->with('error', "No hay stock suficiente de {$producto->nombre}.");
        }

        $carrito[$producto->id] = $nueva;
        session(['carrito' => $carrito]);

        return back()->with('ok', "{$producto->nombre} añadido al carrito.");
    }

    public function vaciar(): RedirectResponse
    {
        session()->forget('carrito');

        return redirect()->route('carrito')->with('ok', 'Carrito vaciado.');
    }
}