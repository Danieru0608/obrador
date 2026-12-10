@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
<h1>Editar: {{ $producto->nombre }}</h1>

<form class="form-card" method="post" action="{{ route('admin.productos.update', $producto->id) }}">
    @csrf
    @method('PUT')

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
    @error('nombre') <p class="flash flash-error">{{ $message }}</p> @enderror

    <label for="categoria">Categoría</label>
    <input type="text" id="categoria" name="categoria" value="{{ old('categoria', $producto->categoria) }}" required>
    @error('categoria') <p class="flash flash-error">{{ $message }}</p> @enderror

    <label for="precio">Precio (€)</label>
    <input type="number" step="0.01" id="precio" name="precio" value="{{ old('precio', $producto->precio) }}" required>
    @error('precio') <p class="flash flash-error">{{ $message }}</p> @enderror

    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" value="{{ old('stock', $producto->stock) }}" required>
    @error('stock') <p class="flash flash-error">{{ $message }}</p> @enderror

    <button type="submit">Actualizar producto</button>
    <a href="{{ route('admin.productos.index') }}">Cancelar</a>
</form>
@endsection
