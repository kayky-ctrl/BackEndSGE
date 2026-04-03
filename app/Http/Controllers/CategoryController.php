<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Retorna todas as categorias para preencher o <select>
        return response()->json(Category::orderBy('name')->get());
    }
}