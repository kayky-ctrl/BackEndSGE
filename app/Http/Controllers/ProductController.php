<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Busca Dinâmica (Nome ou Código)
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filtro por Categoria
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->paginate(15);

        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
        try {

            // Validação
            $request->validate([
                'name' => 'required|unique:products,name',
                'quantity' => 'required|integer|min:0',
                'category_id' => 'required',
            ], [
                'name.unique' => 'Já existe um produto cadastrado com este nome/código.'
            ]);

            $categoryId = $request->category_id;

            // Lógica "Outros": Se enviou um nome de categoria nova
            if ($request->has('new_category_name')) {
                $category = Category::firstOrCreate([
                    'name' => ucwords(strtolower(trim($request->new_category_name)))
                ]);
                $categoryId = $category->id;
            }

            $product = Product::create([
                'name' => $request->name,
                'category_id' => $categoryId,
                'quantity' => $request->quantity,
                'min_stock' => $request->min_stock ?? 2,
            ]);

            return response()->json($product, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Dados inválidos', 'errors' => $e->errors()], 422);
        }
    }

    public function destroy($id)
    {
        // Perfil Administrador (via Middleware na rota)
        $product = Product::findOrFail($id);
        $product::delete(); // Soft Delete (permanece no banco)

        return response()->json(['message' => 'Produto desativado com sucesso.']);
    }
}