<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché antes de sembrar
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── PERMISOS GUARD WEB ───────────────────────────────────────
        $webPermisos = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles',
        ];

        foreach ($webPermisos as $permiso) {
            Permission::firstOrCreate(
                ['name' => $permiso, 'guard_name' => 'web']
            );
        }

        // ─── PERMISOS GUARD API ───────────────────────────────────────
        $apiPermisos = [
            'ver productos',       // mismo nombre, distinto guard = distinto registro
            'confirmar entrega',
        ];

        foreach ($apiPermisos as $permiso) {
            Permission::firstOrCreate(
                ['name' => $permiso, 'guard_name' => 'api']
            );
        }

        // ─── ROLES GUARD WEB ──────────────────────────────────────────
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
            // admin tiene todos los permisos web
        );

        $supervisor = Role::firstOrCreate(['name' => 'supervisor', 'guard_name' => 'web']);
        $supervisor->syncPermissions(
            Permission::where('guard_name', 'web')
                ->whereIn('name', [
                    'ver productos',
                    'editar productos',
                    'registrar movimiento',
                    'aprobar movimiento',
                ])
                ->get()
        );

        $almacenista = Role::firstOrCreate(['name' => 'almacenista', 'guard_name' => 'web']);
        $almacenista->syncPermissions(
            Permission::where('guard_name', 'web')
                ->whereIn('name', [
                    'ver productos',
                    'registrar movimiento',
                ])
                ->get()
        );

        // ─── ROL GUARD API ────────────────────────────────────────────
        $repartidor = Role::firstOrCreate(['name' => 'repartidor', 'guard_name' => 'api']);
        $repartidor->syncPermissions(
            Permission::where('guard_name', 'api')->get()
            // repartidor tiene: ver productos (api) + confirmar entrega (api)
        );

        $this->command->info('✅ Roles y permisos sembrados correctamente.');
    }
}