@extends('layouts.app')

@section('title', 'Gestión de Roles')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h2>🔑 Gestión de Roles</h2>
        <a href="{{ route('roles.create') }}" class="btn btn-primary">➕ Nuevo Rol</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Rol</th>
                <th>Guard</th>
                <th>Permisos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
            <tr>
                <td><strong>{{ $role->name }}</strong></td>
                <td>{{ $role->guard_name }}</td>
                <td>
                    @foreach($role->permissions as $permiso)
                        <span class="badge">{{ $permiso->name }}</span>
                    @endforeach
                </td>
                <td>
                    @if($role->name !== 'admin')
                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning" style="font-size:.8rem;">✏️ Editar</a>
                        <form method="POST" action="{{ route('roles.destroy', $role->id) }}" style="display:inline"
                              onsubmit="return confirm('¿Eliminar rol {{ $role->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:.8rem;">🗑️ Eliminar</button>
                        </form>
                    @else
                        <span style="color:#888; font-size:.85rem;">🔒 Protegido</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection