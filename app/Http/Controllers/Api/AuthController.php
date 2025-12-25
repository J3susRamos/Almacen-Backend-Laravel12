<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //Registrar usuario
      public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $Token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $Token,
            'token_type' => 'Bearer',
        ], 201);
        
    }

    //Logear usuario
    public function login(Request $request)
    {
        // Lógica de autenticación
    }
    //Cerrar sesión
    public function logout(Request $request)
    {
        // Lógica de cierre de sesión
    }

}
