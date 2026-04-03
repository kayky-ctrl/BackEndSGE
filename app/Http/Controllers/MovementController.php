<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MovementController extends Controller
{
    public function move(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:input,output',
            'amount' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);

        if ($request->type === 'output' && $product->quantity < $request->amount) {
            return response()->json([
                'message' => 'Operação cancelada.',
                'error' => "Estoque insuficiente. Disponível: {$product->quantity}"
            ], 422);
        }

        return DB::transaction(function () use ($request) {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);

            // Regra: Bloquear estoque negativo na saída
            if ($request->type === 'output' && $product->quantity < $request->amount) {
                return response()->json(['error' => 'Saldo insuficiente em estoque!'], 422);
            }

            // Atualiza a quantidade
            if ($request->type === 'input') {
                $product->increment('quantity', $request->amount);
            } else {
                $product->decrement('quantity', $request->amount);
            }

            // Registra o Histórico (Log)
            Movement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(), // Pega o Admin/Operador logado
                'type' => $request->type,
                'amount' => $request->amount,
            ]);

            return response()->json([
                'message' => 'Movimentação registrada.',
                'current_quantity' => $product->fresh()->quantity
            ]);
        });
    }

    public function history()
    {
        // Acesso ao log de movimentações (Quem, O que, Quando)
        return response()->json(
            Movement::with(['product', 'user'])
                ->orderBy('created_at', 'desc')
                ->paginate(30)
        );
    }
}