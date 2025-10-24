<?php

namespace App\Livewire\Admin;

use App\Models\Vehiculo;
use Livewire\Component;
use Livewire\WithPagination;

class VehiculoTable extends Component
{
    public $vehiculos;

    public function mount()
    {
        $this->vehiculos = Vehiculo::all(); // o como obtengas los datos
    }

     use WithPagination;
    public function render()
    {       
        $vehiculos = Vehiculo::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.vehiculo-table');
    }
}
