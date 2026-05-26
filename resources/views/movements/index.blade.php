@extends('layouts.app')
@section('title', 'Movimientos')
@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h2>📋 Movimientos de Almacén</h2>
        @can('registrar movimiento')
            <a href="{{ route('movements.create') }}" class="btn btn-primary">➕ Registrar Movimiento</a>
        @endcan
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Usuario</th><th>Almacén</th>
                <th>Tipo</th><th>Descripción</th><th>Estado</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $mov)
            <tr>
                <td>{{ $mov->id }}</td>
                <td>{{ $mov->user->name }}</td>
                <td>Almacén #{{ $mov->warehouse_id }}</td>
                <td>
                    <span class="badge" style="background:{{ $mov->type === 'entrada' ? '#2a9d8f' : '#e63946' }}">
                        {{ ucfirst($mov->type) }}
                    </span>
                </td>
                <td>{{ $mov->description ?? '—' }}</td>
                <td>
                    @if($mov->approved)
                        <span class="badge" style="background:#2a9d8f;">✅ Aprobado</span>
                    @else
                        <span class="badge" style="background:#f4a261;">⏳ Pendiente</span>
                    @endif
                </td>
                <td>
                    {{-- Punto 10: botón Aprobar oculto con @can --}}
                    @can('aprobar', $mov)
                        @if(!$mov->approved)
                            <form method="POST" action="{{ route('movements.update', $mov->id) }}" style="display:inline">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-success" style="font-size:.8rem;">✅ Aprobar</button>
                            </form>
                        @endif
                    @endcan

                    @role('admin')
                        <form method="POST" action="{{ route('movements.destroy', $mov->id) }}" style="display:inline"
                              onsubmit="return confirm('¿Eliminar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:.8rem;">🗑️</button>
                        </form>
                    @endrole
                </td>
            </tr>
            @empty
                <tr><td colspan="7" style="text-align:center; color:#888;">No hay movimientos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection