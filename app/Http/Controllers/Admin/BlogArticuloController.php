<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogArticulo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BlogArticuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return view('admin.blog.index');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'contenido' => 'nullable|string',
            'estado' => 'required|string|in:publicado,borrador',
        ]);

        try {
            $validator->validate();

            BlogArticulo::create([
                'titulo' => $request->titulo,
                'contenido' => $request->contenido,
                'estado' => $request->estado,
            ]);

            return redirect()->route('admin.blog.index')
                ->with('success', 'El Blog de articulos fue registrado correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator->errors())->withInput();
        }
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'contenido' => 'nullable|string',
            'estado' => 'required|string|in:publicado,borrador',
        ]);

        try {
            $validator->validate();
            $blogarticulo = BlogArticulo::findOrFail($id);
            BlogArticulo::update([
                'titulo' => $request->titulo,
                'contenido' => $request->contenido,
                'estado' => $request->estado,
            ]);

            return redirect()->route('admin.blog.index')
                ->with('success', 'El Blog de articulos fue registrado correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator->errors())->withInput();
        }
    }

    public function destroy(string $id)
    {
        BlogArticulo::find($id)->delete();
        return redirect()->route('admin.blog.index')->with('success', 'El blog fue eliminado correctamente.');
    }
}
