<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\ValidationProductRequest;
use App\Http\Requests\ValidationProductUpdateRequest;

class ProductoController extends Controller
{
    public function index()
    {
        return view('admin.producto.index');
    }

    public function store(ValidationProductRequest $request)
    {
        Product::create($request->validated());

        return redirect()->route('admin.producto.index')
            ->with('success', 'El producto fue registrado correctamente.');
    }

    public function update(ValidationProductUpdateRequest $request, string $id)
    {
        $producto = Product::findOrFail($id);
        $producto->update($request->validated());

        return redirect()->route('admin.producto.index')
            ->with('success', 'El producto fue actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('admin.producto.index')
            ->with('success', 'El producto fue eliminado correctamente.');
    }
}

