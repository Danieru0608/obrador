<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class TemaController extends Controller
{
    public function cambiar(string $valor): RedirectResponse
    {
        $respuesta = redirect()->route('catalogo');

        if (in_array($valor, ['light', 'dark'], true)) {
            // 60 minutos * 24 horas * 30 días
            return $respuesta->withCookie(cookie('theme', $valor, 60 * 24 * 30));
        }

        if ($valor === 'reset') {
            return $respuesta->withCookie(cookie()->forget('theme'));
        }

        return $respuesta;
    }
}