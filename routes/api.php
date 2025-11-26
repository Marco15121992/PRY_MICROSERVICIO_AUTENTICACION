<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// LOGIN: valida email + password y devuelve token
Route::post('/login', [AuthController::class, 'login']);

// Ruta para crear token "a mano"
Route::post('/tokens/create', function (Request $request) {

    $request->validate([
        'token_name' => 'required|string',
    ]);

    $user = User::where('email', 'mvpoaquiza@espe.edu.ec')->first();

    if (! $user) {
        return response()->json([
            'message' => 'Usuario no encontrado',
        ], 404);
    }

    $token = $user->createToken($request->token_name);

    return response()->json([
        'token' => $token->plainTextToken,
    ]);
});

// Endpoint para que OTROS microservicios validen el token
Route::middleware('auth:sanctum')->get('/validate-token', function (Request $request) {
    return response()->json([
        'valid' => true,
        'user'  => $request->user(),
    ]);
});

// Ruta de ejemplo
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
