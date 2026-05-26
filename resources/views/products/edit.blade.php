@extends('layouts.app')
@section('title', 'Editar Producto')
@section('content')
<div class="card" style="max-width:500px;">
    <h2 style="margin-bottom:1.5rem;">✏️ Editar Producto #{{ $id }}</h2>
    <form method="POST" action="{{ route('products.update', $id) }}">
        @csrf @method('PUT')
        <label>Nombre</label>
        <input type="text" name="nombre" required value="Caja de tornillos">
        <label>Stock</label>
        <input type="text" name="stock" required value="200">
        <div style="display:flex; gap:1rem;">
            <button type="submit" class="btn btn-primary">💾 Actualizar</button>
            <a href="{{ route('products.index') }}" class="btn btn-warning">← Volver</a>
        </div>
    </form>
</div>
@endsection