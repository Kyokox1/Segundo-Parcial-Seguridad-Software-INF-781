<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — guard: api (Sanctum tokens)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/products', [\App\Http\Controllers\Api\ProductApiController::class, 'index']);
    Route::post('/products', [\App\Http\Controllers\Api\ProductApiController::class, 'store']);
    Route::post('/deliveries/{id}/confirm', [\App\Http\Controllers\Api\DeliveryController::class, 'confirm']);
});

// Endpoint para obtener token Sanctum (pruebas con Bruno)
Route::post('/sanctum/token', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales inválidas'], 401);
    }

    $token = $user->createToken('api-token', ['*'])->plainTextToken;

    return response()->json(['token' => $token]);
});