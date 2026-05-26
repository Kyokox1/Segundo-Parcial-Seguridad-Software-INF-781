@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h2>📦 Inventario de Productos</h2>
        @can('crear productos')
            <a href="{{ route('products.create') }}" class="btn btn-primary">➕ Crear Producto</a>
        @endcan
    </div>

    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Stock</th><th>Acciones</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Caja de tornillos</td>
                <td>200</td>
                <td style="display:flex; gap:.5rem; flex-wrap:wrap;">

                    <a href="{{ route('products.show', 1) }}" class="btn btn-warning" style="font-size:.8rem;">👁 Ver</a>

                    @can('editar productos')
                        <a href="{{ route('products.edit', 1) }}" class="btn btn-primary" style="font-size:.8rem;">✏️ Editar</a>
                    @endcan

                    @can('eliminar productos')
                        <form method="POST" action="{{ route('products.destroy', 1) }}" style="display:inline"
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:.8rem;">🗑️ Eliminar</button>
                        </form>
                    @endcan

                </td>
            </tr>
        </tbody>
    </table>
</div>

@role('admin|supervisor')
<div class="card">
    <h3>📋 Movimientos pendientes de aprobación</h3>
    <p style="color:#888; margin-top:.5rem;">No hay movimientos pendientes.</p>
    @can('aprobar movimiento')
        <button class="btn btn-success" style="margin-top:.5rem;">✅ Aprobar seleccionados</button>
    @endcan
</div>
@endrole

@endsection