<?php

namespace App\Livewire\Admin;

use App\Models\BlogArticulo;
use Livewire\Component;
use Livewire\WithPagination;

class BlogArticuloTable extends Component
{
    use WithPagination;

    public function render()
    {
        $articulos = BlogArticulo::orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.admin.blog-articulo-table', compact('articulos'));
    }
}

