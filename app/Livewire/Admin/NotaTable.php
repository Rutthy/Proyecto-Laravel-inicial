<?php

namespace App\Livewire\Admin;

use App\Models\Nota;
use Livewire\Component;


class NotaTable extends Component
{
    public function render()
    {
        $notas = Nota::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.nota-table');
    }
}
