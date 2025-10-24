<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehiculo;
use App\Http\Requests\ValidationVehiculoRequest;
use App\Http\Requests\ValidationVehiculoUpdateRequest;

class VehiculoController extends Controller
{
    public function index()
    {
        return view('admin.vehiculo.index');
    }

    public function store(ValidationVehiculoRequest $request)
    {
        Vehiculo::create($request->validated());

        return redirect()->route('admin.vehiculo.index')
            ->with('success', 'El vehículo fue registrado correctamente.');
    }

    public function update(ValidationVehiculoUpdateRequest $request, string $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->update($request->validated());

        return redirect()->route('admin.vehiculo.index')
            ->with('success', 'El vehículo fue actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        Vehiculo::findOrFail($id)->delete();

        return redirect()->route('admin.vehiculo.index')
            ->with('success', 'El vehículo fue eliminado correctamente.');
    }
}
