<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    // 📥 GET /api/products - Listar todos los productos
    public function index(): JsonResponse
    {
        $products = Product::all();
        return response()->json([
            'success' => true,
            'message' => 'Productos obtenidos correctamente',
            'data' => $products
        ], 200);
    }

    // ➕ POST /api/products - Crear un nuevo producto
    public function store(Request $request): JsonResponse
    {
        // NOTE: replace with proper validation rules as needed
        $product = Product::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Producto creado correctamente',
            'data' => $product
        ], 201);
    }

    // 🔍 GET /api/products/{id} - Obtener un producto específico
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Producto obtenido correctamente',
            'data' => $product
        ], 200);
    }

    // ✏️ PUT/PATCH /api/products/{id} - Actualizar un producto
    // ✏️ PUT/PATCH /api/products/{id} - Actualizar un producto
    public function update(Request $request, Product $product): JsonResponse
    {
        // NOTE: replace with proper validation or create App\Http\Requests\UpdateProductRequest
        $product->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado correctamente',
            'data' => $product
        ], 200);
    }
    // 🗑️ DELETE /api/products/{id} - Eliminar un producto
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado correctamente',
            'data' => null
        ], 204);
    }
}


