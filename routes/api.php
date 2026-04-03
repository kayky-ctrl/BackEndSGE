<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/healthcheck', function () {
    return response()->json(['status' => 'ok'], 200);
});

// --- ROTAS PÚBLICAS (Login) ---
Route::post('/login', [AuthController::class, 'login']);


// --- ROTAS PROTEGIDAS (Precisa estar logado) ---
Route::middleware('auth:sanctum')->group(function () {

    // 1. Perfil OPERADOR & ADMIN (Ações Comuns)

    // Listar produtos (Dashboard com busca e paginação)
    Route::get('/products', [ProductController::class, 'index']);

    // Listar categorias (Para preencher os selects do formulário)
    Route::get('/categories', [CategoryController::class, 'index']);

    // Realizar Movimentação (Entrada/Saída/Retirada)
    // O Controller usará Auth::id() para gravar quem fez a ação
    Route::post('/movements', [MovementController::class, 'move']);


    // 2. Perfil EXCLUSIVO ADMINISTRADOR
    // Usamos um middleware customizado ou uma checagem simples
    Route::middleware('can:admin-only')->group(function () {

        // Cadastrar novo produto (com a lógica de nova categoria)
        Route::post('/products', [ProductController::class, 'store']);

        // Editar produto existente
        Route::put('/products/{id}', [ProductController::class, 'update']);

        // Soft Delete (Ocultar produto)
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);

        // Logs de Movimentação (Rastreabilidade total: quem, o quê, quando)
        Route::get('/movements/history', [MovementController::class, 'history']);

        // Gestão de Usuários (Opcional, conforme seu requisito 2)
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::patch('/users/{id}/status', [UserController::class, 'toggleStatus']);
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});