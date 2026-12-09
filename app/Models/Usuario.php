<?php

namespace App\Models;

use App\Enums\Rol;
use Illuminate\Support\Facades\Hash;

/** Un usuario de la tienda. */
final class Usuario
{
    public function __construct(
        public readonly string $email,
        public readonly string $nombre,
        public readonly Rol $rol,
        private readonly string $hash,
    ) {
    }

    /** Comprueba una contraseña en claro contra el hash guardado. */
    public function claveCorrecta(string $clave): bool
    {
        return Hash::check($clave, $this->hash);
    }

    public function esAdmin(): bool
    {
        return $this->rol === Rol::Admin;
    }
}