<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Autentica o usuário e gera um Token de Acesso (Sanctum)
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'E-mail ou senha inválidos.'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Sua conta está desativada.'], 403);
        }

        return response()->json([
            'token' => $user->createToken($request->device_name)->plainTextToken,
            'user' => $user
        ], 200);
    }

    /**
     * Revoga o token atual (Logout)
     */
    public function logout(Request $request)
    {
        // Deleta o token que está sendo usado na requisição atual
        $request->user()->tokens()->where('id', $request->user()->currentAccessToken()->id)->delete();
        
        return response()->json(['message' => 'Logout realizado com sucesso.']);
    }

    /**
     * Retorna os dados do usuário logado (Check Auth)
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}