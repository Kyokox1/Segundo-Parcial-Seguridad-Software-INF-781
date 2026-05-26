@extends('layouts.app')
@section('title', 'Ver Producto')
@section('content')
<div class="card" style="max-width:500px;">
    <h2>📦 Detalle del Producto #{{ $id }}</h2>
    <p style="margin-top:1rem;"><strong>Nombre:</strong> Caja de tornillos</p>
    <p style="margin-top:.5rem;"><strong>Stock:</strong> 200</p>
    <div style="margin-top:1.5rem;">
        <a href="{{ route('products.index') }}" class="btn btn-warning">← Volver</a>
    </div>
</div>
@endsection