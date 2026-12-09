<?php

namespace App\Enums;

/** Roles posibles de un usuario de la tienda. */
enum Rol: string
{
    case Admin = 'admin';
    case Cliente = 'customer';
}