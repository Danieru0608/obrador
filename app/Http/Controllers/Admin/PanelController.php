<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\UsuarioRepositorio;

class PanelController extends Controller
{
    public function __construct(private UsuarioRepositorio $usuarios)
    {
    }

    public function index()
    {
        return view('admin.panel', ['usuarios' => $this->usuarios->todos()]);
    }
}