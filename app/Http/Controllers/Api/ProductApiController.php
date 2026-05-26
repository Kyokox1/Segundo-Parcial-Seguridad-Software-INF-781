<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (! $request->user()->hasPermissionTo('ver productos', 'api')) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json([
            'data' => [
                ['id' => 1, 'nombre' => 'Caja de tornillos', 'stock' => 200],
                ['id' => 2, 'nombre' => 'Paleta de madera',  'stock' => 50],
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        // 'crear productos' NO existe en el guard api — eso es exactamente
        // lo que garantiza el aislamiento de guards. Capturamos la excepción
        // y devolvemos 403, que es el comportamiento correcto de seguridad.
        try {
            $tiene = $request->user()->hasPermissionTo('crear productos', 'api');
        } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
            // El permiso no existe en el guard api → acceso denegado
            $tiene = false;
        }

        if (! $tiene) {
            return response()->json([
                'message' => 'No tienes permiso para crear productos.',
                'reason'  => 'El permiso crear productos no existe en el guard api. '
                           . 'La separación de guards impide que un token de repartidor '
                           . 'acceda a operaciones exclusivas del guard web.',
            ], 403);
        }

        return response()->json(['message' => 'Producto creado']);
    }
}