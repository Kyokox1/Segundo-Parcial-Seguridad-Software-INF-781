@extends('layouts.app')
@section('title', 'Registrar Movimiento')
@section('content')
<div class="card" style="max-width:500px;">
    <h2 style="margin-bottom:1.5rem;">➕ Registrar Movimiento</h2>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('movements.store') }}">
        @csrf

        <label>Tu almacén</label>
        <input type="text" value="Almacén #{{ auth()->user()->warehouse_id ?? 'Sin asignar' }}" disabled
               style="background:#f0f0f0; color:#888;">

        <label>Tipo de movimiento</label>
        <select name="type" required>
            <option value="">— Seleccionar —</option>
            <option value="entrada" {{ old('type') === 'entrada' ? 'selected' : '' }}>📥 Entrada</option>
            <option value="salida"  {{ old('type') === 'salida'  ? 'selected' : '' }}>📤 Salida</option>
        </select>

        <label>Descripción (opcional)</label>
        <input type="text" name="description" value="{{ old('description') }}" placeholder="Ej: Recepción de proveedor XYZ">

        <div style="display:flex; gap:1rem; margin-top:.5rem;">
            <button type="submit" class="btn btn-primary">💾 Registrar</button>
            <a href="{{ route('movements.index') }}" class="btn btn-warning">← Volver</a>
        </div>
    </form>
</div>
@endsection