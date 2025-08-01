<?php

namespace App\Livewire;

use App\Models\Venta;
use Carbon\Carbon;
use Livewire\Component;

class VentasMes extends Component
{
    public function render()
    {
        $inicioMes = Carbon::now()->startOfMonth();
        $ventas = Venta::with('user')
            ->where('created_at', '>=', $inicioMes)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.ventas-mes', [
            'ventas' => $ventas
        ]);
    }
}
