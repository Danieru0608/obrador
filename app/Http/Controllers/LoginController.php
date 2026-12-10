<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(private UsuarioRepositorio $usuarios)
    {
    }

    public function mostrar()
    {
        return view('auth.login');
    }

    public function entrar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $usuario = $this->usuarios->porEmail($datos['email']);

        if ($usuario === null || ! $usuario->claveCorrecta($datos['password'])) {
            return back()->withErrors(['email' => 'Correo o contraseña incorrectos.'])->onlyInput('email');
        }

        $request->session()->regenerate(); // evita la fijación de sesión
        session(['usuario' => [
            'email' => $usuario->email,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rol->value,
        ]]);

        return redirect()->intended(route('catalogo'))->with('ok', 'Has iniciado sesión.');
    }

    public function salir(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalogo')->with('ok', 'Sesión cerrada.');
    }
}