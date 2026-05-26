@extends('layouts.app')

@section('title', 'Editar Rol')

@section('content')
<div class="card" style="max-width:600px;">
    <h2 style="margin-bottom:1.5rem;">✏️ Editar Rol: <em>{{ $role->name }}</em></h2>

    <form method="POST" action="{{ route('roles.update', $role->id) }}">
        @csrf @method('PUT')

        <label for="name">Nombre del rol</label>
        <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" required>
        @error('name') <p style="color:#e63946; font-size:.85rem; margin-top:-.75rem; margin-bottom:.75rem;">{{ $message }}</p> @enderror

        <label>Permisos del guard web</label>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:.5rem; margin-bottom:1rem;">
            @foreach($permisos as $permiso)
                <label style="font-weight:normal; display:flex; align-items:center; gap:.5rem;">
                    <input type="checkbox" name="permissions[]" value="{{ $permiso->name }}"
                        {{ in_array($permiso->id, $permisosDelRol) ? 'checked' : '' }}>
                    {{ $permiso->name }}
                </label>
            @endforeach
        </div>

        <div style="display:flex; gap:1rem;">
            <button type="submit" class="btn btn-primary">💾 Actualizar Rol</button>
            <a href="{{ route('roles.index') }}" class="btn btn-warning">← Volver</a>
        </div>
    </form>
</div>
@endsection