<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validar datos
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2. Buscar usuario por email
        $user = User::where('email', $request->email)->first();

        // 3. Verificar credenciales
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas',
            ], 401);
        }

        // 4. Crear token (puedes usar un nombre fijo o recibido)
        $tokenName = $request->token_name ?? 'auth_token';

        $token = $user->createToken($tokenName)->plainTextToken;

        // 5. Devolver token
        return response()->json([
            'token' => $token,
        ], 200);
    }
}
