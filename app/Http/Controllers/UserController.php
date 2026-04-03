<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Lista todos os usuários (Apenas Admin)
     */
    public function index()
    {
        // Retorna usuários ordenados por nome
        return response()->json(User::orderBy('name')->get());
    }

    /**
     * Cria um novo usuário (Admin ou Operador)
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'     => 'required|string',
                'email'    => 'required|email|unique:users,email', // AQUI ESTÁ A MÁGICA
                'password' => 'required|min:6',
                'role'     => 'required|in:admin,operator',
            ], [
                'email.unique' => 'Este e-mail já está cadastrado no sistema.'
            ]);

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password), // Criptografia Bcrypt
                'role'     => $request->role,
                'is_active' => true,
            ]);
            return response()->json($user, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Erro interno ao criar usuário.'], 500);
        }
    }

    /**
     * Atualiza dados do usuário
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'string|max:255',
            'email' => ['email', Rule::unique('users')->ignore($user->id)],
            'role'  => 'in:admin,operator',
        ]);

        $user->update($request->only(['name', 'email', 'role']));

        // Atualiza a senha apenas se for enviada
        if ($request->has('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return response()->json(['message' => 'Dados atualizados!', 'user' => $user]);
    }

    /**
     * Desativa/Ativa um usuário (Soft Block)
     * Em vez de deletar, mudamos o status para manter integridade dos logs.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // Impede que o admin desative a si próprio por engano
        if ($user->id === Auth::id()) {
            return response()->json(['error' => 'Você não pode desativar sua própria conta.'], 403);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'ativada' : 'desativada';
        return response()->json(['message' => "Conta de {$user->name} foi {$status}."]);
    }
}