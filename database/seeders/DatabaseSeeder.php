<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        // ── Admin ──────────────────────────────────────────────
        $admin = User::factory()->create([
            'name'     => 'Admin AlmaTrack',
            'email'    => 'admin@almatrack.com',
            'password' => bcrypt('password'),
            'warehouse_id' => 1,
        ]);
        $admin->assignRole('admin'); // guard web por defecto

        // ── Supervisor ─────────────────────────────────────────
        $supervisor = User::factory()->create([
            'name'         => 'Supervisor Test',
            'email'        => 'supervisor@almatrack.com',
            'password'     => bcrypt('password'),
            'warehouse_id' => 1,
        ]);
        $supervisor->assignRole('supervisor');

        // ── Almacenista ────────────────────────────────────────
        $almacenista = User::factory()->create([
            'name'         => 'Almacenista Test',
            'email'        => 'almacenista@almatrack.com',
            'password'     => bcrypt('password'),
            'warehouse_id' => 1,
        ]);
        $almacenista->assignRole('almacenista');

        // ── Repartidor (API) ───────────────────────────────────
        $repartidor = User::factory()->create([
            'name'     => 'Repartidor Test',
            'email'    => 'repartidor@almatrack.com',
            'password' => bcrypt('password'),
        ]);
        $rolRepartidor = Role::where('name', 'repartidor')
            ->where('guard_name', 'api')
            ->first();
        $repartidor->roles()->attach($rolRepartidor->id, [
            'model_type' => get_class($repartidor),
        ]);
    }
}