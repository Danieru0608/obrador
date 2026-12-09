<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;

class CatalogoController extends Controller
{
    public function __construct(private ProductoRepositorio $productos)
    {
    }

    public function index()
    {
        // Pide los datos al REPOSITORIO y se los entrega a la VISTA
        return view('catalogo.index', ['productos' => $this->productos->todos()]);
    }

    public function agotados()
    {
        return view('catalogo.agotados', ['productos' => $this->productos->agotados()]);
    }
}