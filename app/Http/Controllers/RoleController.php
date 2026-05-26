<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        // Solo quienes tengan 'gestionar roles' pueden acceder
        return [
            new Middleware('permission:gestionar roles'),
        ];
    }

    public function index()
    {
        $roles = Role::where('guard_name', 'web')->with('permissions')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permisos = Permission::where('guard_name', 'web')->get();
        return view('roles.create', compact('permisos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|unique:roles,name',
            'permissions' => 'array',
        ]);

        $role = Role::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        // Refrescar caché de Spatie (Parte E punto 15)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', 'Rol creado y caché refrescada.');
    }

    public function edit(string $id)
    {
        $role    = Role::findOrFail($id);
        $permisos = Permission::where('guard_name', 'web')->get();
        $permisosDelRol = $role->permissions->pluck('id')->toArray();

        return view('roles.edit', compact('role', 'permisos', 'permisosDelRol'));
    }

    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        // Parte E punto 16 — Impedir edición/eliminación del rol admin
        if ($role->name === 'admin') {
            return back()->with('error', '🚫 El rol admin es crítico y no puede modificarse.');
        }

        $request->validate([
            'name'        => 'required|string|unique:roles,name,'.$role->id,
            'permissions' => 'array',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        // Refrescar caché
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', 'Rol actualizado y caché refrescada.');
    }

    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        // Parte E punto 16 — Impedir eliminar el rol 'admin'
        if ($role->name === 'admin') {
            return back()->with('error', '🚫 El rol admin no puede eliminarse. Es crítico del sistema.');
        }

        $role->delete();

        // Refrescar caché
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')
            ->with('success', 'Rol eliminado.');
    }
}