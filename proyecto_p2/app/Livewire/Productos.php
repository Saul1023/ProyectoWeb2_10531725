<?php

namespace App\Livewire;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Productos extends Component
{
    public $productos;
    public $modal = false;
    public $search = '';
    public function render()
    {
        $this->productos = Producto::all();
        return view('livewire.productos',[
            'productos' => $this->productos
        ]);
    }
    public function getProductos(): Collection
    {
        return Producto::query()
            ->when($this->search, function($query) {
                $query->where('nombre', 'like', '%'.$this->search.'%');
            })
            ->orderBy('nombre')
            ->get();
    }
}
