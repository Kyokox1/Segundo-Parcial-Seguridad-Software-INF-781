<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function confirm(Request $request, int $id): JsonResponse
    {
        if (! $request->user()->hasPermissionTo('confirmar entrega', 'api')) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json([
            'message'      => "Entrega #{$id} confirmada correctamente.",
            'confirmed_by' => $request->user()->name,
        ]);
    }
}