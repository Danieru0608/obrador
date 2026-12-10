@extends('layouts.app')

@section('titulo', 'Gestionar productos')

@section('contenido')
<div class="toolbar">
    <h1>Productos del obrador</h1>
    <a class="button" href="{{ route('admin.productos.create') }}">+ Nuevo producto</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th class="num">Precio</th>
            <th class="num">Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->categoria }}</td>
                <td class="num">{{ $producto->precioFormateado() }}</td>
                <td class="num">{{ $producto->stock }}</td>
                <td>
                    <a href="{{ route('admin.productos.edit', $producto->id) }}">Editar</a>
                    <form method="post" action="{{ route('admin.productos.destroy', $producto->id) }}" style="display:inline;" onsubmit="return confirm('¿Eliminar {{ $producto->nombre }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="secondary">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
