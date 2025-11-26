<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class TokenController extends Controller
{
    public function create(Request $request)
    {
        // Validar el nombre del token que envías desde Postman
        $request->validate([
            'token_name' => 'required|string',
        ]);

        // Mientras haces pruebas, puedes usar el primer usuario de la BD
        // Luego lo cambias por auth()->user() cuando tengas login
        $user = User::first(); 

        if (! $user) {
            return response()->json(['message' => 'No hay usuarios en la base de datos'], 400);
        }

        // Si usas Sanctum:
        $token = $user->createToken($request->token_name);

        return response()->json([
            'token' => $token->plainTextToken,
        ]);
    }
}
