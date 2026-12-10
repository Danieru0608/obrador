@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
<h1>Nuevo producto</h1>

<form class="form-card" method="post" action="{{ route('admin.productos.store') }}">
    @csrf

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
    @error('nombre') <p class="flash flash-error">{{ $message }}</p> @enderror

    <label for="categoria">Categoría</label>
    <input type="text" id="categoria" name="categoria" value="{{ old('categoria') }}" required>
    @error('categoria') <p class="flash flash-error">{{ $message }}</p> @enderror

    <label for="precio">Precio (€)</label>
    <input type="number" step="0.01" id="precio" name="precio" value="{{ old('precio') }}" required>
    @error('precio') <p class="flash flash-error">{{ $message }}</p> @enderror

    <label for="stock">Stock inicial</label>
    <input type="number" id="stock" name="stock" value="{{ old('stock', 10) }}" required>
    @error('stock') <p class="flash flash-error">{{ $message }}</p> @enderror

    <button type="submit">Guardar producto</button>
    <a href="{{ route('admin.productos.index') }}">Cancelar</a>
</form>
@endsection
