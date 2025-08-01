<?php

namespace App\Livewire;

use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CrearVenta extends Component
{
    public $nombre_cliente;
    public $producto_id;
    public $cantidad;
    public $productos_seleccionados = [];
    public $total = 0;
    public function render()
    {
        return view('livewire.crear-venta', [
            'productos_disponibles' => Producto::where('estado', true)->get(),
        ]);
    }
    public function agregarProducto()
    {
        $producto = Producto::find($this->producto_id);

        if (!$producto || $this->cantidad <= 0 || $this->cantidad > $producto->cantidad) {
            $this->addError('producto_id', 'Producto inválido o sin stock suficiente.');
            return;
        }

        foreach ($this->productos_seleccionados as $p) {
            if ($p['id'] == $producto->id) {
                $this->addError('producto_id', 'Este producto ya fue agregado.');
                return;
            }
        }

        $subtotal = $producto->precio * $this->cantidad;

        $this->productos_seleccionados[] = [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'cantidad' => $this->cantidad,
            'precio' => $producto->precio,
            'subtotal' => $subtotal,
        ];

        $this->calcularTotal();
        $this->producto_id = '';
        $this->cantidad = '';
    }

    public function quitarProducto($id)
    {
        $this->productos_seleccionados = array_filter($this->productos_seleccionados, function ($item) use ($id) {
            return $item['id'] != $id;
        });

        $this->calcularTotal();
    }

    public function calcularTotal()
    {
        $this->total = array_reduce($this->productos_seleccionados, function ($carry, $item) {
            return $carry + $item['subtotal'];
        }, 0);
    }
    public function guardarVenta()
    {
        if (empty($this->productos_seleccionados)) {
            session()->flash('error', 'Debe agregar al menos un producto a la venta.');
            return;
        }

        if (empty($this->nombre_cliente)) {
            session()->flash('error', 'Debe ingresar el nombre del cliente.');
            return;
        }
        DB::beginTransaction();
        try {
            // Guardar la venta
            $venta = Venta::create([
                'nombre_cliente' => $this->nombre_cliente,
                'user_id' => Auth::id(), // Asegúrate que el usuario esté autenticado
                'monto_total' => $this->total,
            ]);

            foreach ($this->productos_seleccionados as $p) {
                // Guardar detalle
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $p['id'],
                    'cantidad' => $p['cantidad'],
                    'precio_unitario' => $p['precio'],
                    'subtotal' => $p['subtotal'],
                ]);

                // Actualizar stock
                $producto = Producto::find($p['id']);
                if ($producto) {
                    $producto->cantidad -= $p['cantidad'];
                    $producto->save();
                }
            }
            DB::commit();
            session()->flash('message', 'Venta registrada exitosamente.');
            $this->reset([
                'nombre_cliente',
                'producto_id',
                'cantidad',
                'productos_seleccionados',
                'total'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al registrar la venta: ' . $e->getMessage());
        }
    }
}
