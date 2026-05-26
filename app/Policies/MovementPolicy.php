<?php

namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{
    /**
     * Aprobar movimiento: solo quien tenga el permiso 'aprobar movimiento' (guard web).
     */
    public function aprobar(User $user, Movement $movement): bool
    {
        return $user->hasPermissionTo('aprobar movimiento', 'web');
    }

    /**
     * Registrar movimiento:
     * - admin y supervisor: pueden registrar en cualquier almacén.
     * - almacenista: solo puede registrar movimientos de SU propio almacén.
     */
    public function registrar(User $user, Movement $movement): bool
    {
        if ($user->hasPermissionTo('aprobar movimiento', 'web')) {
            // admin y supervisor tienen este permiso → acceso total
            return true;
        }

        if ($user->hasPermissionTo('registrar movimiento', 'web')) {
            // almacenista → solo su almacén
            return $user->warehouse_id === $movement->warehouse_id;
        }

        return false;
    }
}