<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class NotaController extends Controller
{

    public function index()
    {
        return view('admin.nota.index');
    }

   
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_estudiante' => 'required|string|max:255',
            'materia' => 'required|string|max:255',
            'nota' => 'required|decimal|min:0',
        ]);

        try {
            $validator->validate();

            Nota::create([
                'nombre_estudiante' => $request->nombre_estudiante,
                'materia' => $request->materia,
                'nota' => $request->nota,
            ]);

            return redirect()->route('admin.nota.index')
                ->with('success', 'La nota fue registrado correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator->errors())->withInput();
        }
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre_estudiante' => 'required|string|max:255',
            'materia' => 'required|string|max:255',
            'nota' => 'required|decimal|min:0',
        ]);


        try {
            $validator->validate();

            $nota = Nota::findOrFail($id);
            Nota::update([
                'nombre_estudiante' => $request->nombre_estudiante,
                'materia' => $request->materia,
                'nota' => $request->nota,
            ]);

            return redirect()->route('admin.nota.index')
                ->with('success', 'La nota fue actualizado correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator->errors())->withInput();
        }
    }

    public function destroy(string $id)
    {
        Nota::find($id)->delete();
        return redirect()->route('admin.nota.index')->with('success', 'La nota fue eliminado correctamente.'); 
    }
}
