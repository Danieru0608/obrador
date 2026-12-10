<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Valida los datos del formulario de creación y edición de productos. */
class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'categoria' => ['required', 'string', 'max:50'],
            'precio' => ['required', 'numeric', 'min:0.01', 'max:999.99'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }
}