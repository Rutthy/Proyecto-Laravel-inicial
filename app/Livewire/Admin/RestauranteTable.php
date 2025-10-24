<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Restaurante;


class RestauranteTable extends Component
{
    public function render()
    {
        $restaurantes = Restaurante::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.restaurante-table', compact('restaurantes'));
    }
}
