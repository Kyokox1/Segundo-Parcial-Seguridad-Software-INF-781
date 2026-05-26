@extends('layouts.app')
@section('title', 'Crear Producto')
@section('content')
<div class="card" style="max-width:500px;">
    <h2 style="margin-bottom:1.5rem;">➕ Crear Producto</h2>
    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <label>Nombre</label>
        <input type="text" name="nombre" required placeholder="Nombre del producto">
        <label>Stock</label>
        <input type="text" name="stock" required placeholder="Cantidad">
        <div style="display:flex; gap:1rem;">
            <button type="submit" class="btn btn-primary">💾 Guardar</button>
            <a href="{{ route('products.index') }}" class="btn btn-warning">← Volver</a>
        </div>
    </form>
</div>
@endsection