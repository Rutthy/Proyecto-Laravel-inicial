<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NotaController extends Controller
{
    // 📄 Mostrar listado de notas
    public function index()
    {
        $notas = Nota::all();

        return view('admin.nota.index', compact('notas'));
    }

    // ➕ Registrar nueva nota
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_estudiante' => 'required|string|max:255',
            'materia' => 'required|string|max:255',
            'nota' => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Nota::create($validator->validated());

        return redirect()
            ->route('admin.nota.index')
            ->with('success', 'La nota fue registrada correctamente.');
    }

    // ✏️ Actualizar nota existente
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre_estudiante' => 'required|string|max:255',
            'materia' => 'required|string|max:255',
            'nota' => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $nota = Nota::findOrFail($id);
        $nota->update($validator->validated());

        return redirect()
            ->route('admin.nota.index')
            ->with('success', 'La nota fue actualizada correctamente.');
    }

    // 🗑️ Eliminar nota
    public function destroy(string $id)
    {
        $nota = Nota::findOrFail($id);
        $nota->delete();

        return redirect()
            ->route('admin.nota.index')
            ->with('success', 'La nota fue eliminada correctamente.');
    }
}
