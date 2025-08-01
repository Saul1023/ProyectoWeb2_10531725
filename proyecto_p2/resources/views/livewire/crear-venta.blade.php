<div class="p-6 bg-white rounded-lg shadow-md max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6">Registrar Nueva Venta</h2>

    {{-- Mensajes --}}
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4 shadow-sm border border-green-300">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4 shadow-sm border border-red-300">
            {{ session('error') }}
        </div>
    @endif

    {{-- Datos del Cliente --}}
    <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Nombre del Cliente</label>
        <input type="text" wire:model="nombre_cliente" placeholder="Ej. Juan Pérez"
               class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
        @error('nombre_cliente') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Agregar Producto --}}
    <div class="bg-gray-50 border rounded-lg p-4 mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Agregar Producto</h3>
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block font-medium text-sm mb-1">Producto</label>
                <select wire:model="producto_id"
                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="">Seleccione un producto</option>
                    @foreach($productos_disponibles as $producto)
                        <option value="{{ $producto->id }}">
                            {{ $producto->nombre }} - {{ number_format($producto->precio, 2) }} Bs (Stock: {{ $producto->cantidad }})
                        </option>
                    @endforeach
                </select>
                @error('producto_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="w-full md:w-32">
                <label class="block font-medium text-sm mb-1">Cantidad</label>
                <input type="number" min="1" wire:model="cantidad"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                @error('cantidad') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-end">
                <button wire:click="agregarProducto"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded transition">
                    Agregar
                </button>
            </div>
        </div>
    </div>

    {{-- Lista de Productos Seleccionados --}}
    @if(count($productos_seleccionados) > 0)
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Productos Seleccionados</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border border-gray-200 shadow-sm rounded">
                    <thead class="bg-indigo-100">
                        <tr>
                            <th class="px-4 py-2 border">Producto</th>
                            <th class="px-4 py-2 border">Cantidad</th>
                            <th class="px-4 py-2 border">Precio Unitario</th>
                            <th class="px-4 py-2 border">Subtotal</th>
                            <th class="px-4 py-2 border">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @foreach($productos_seleccionados as $item)
                            <tr>
                                <td class="border px-4 py-2">{{ $item['nombre'] }}</td>
                                <td class="border px-4 py-2 text-center">{{ $item['cantidad'] }}</td>
                                <td class="border px-4 py-2 text-right">{{ number_format($item['precio'], 2) }} Bs</td>
                                <td class="border px-4 py-2 text-right font-semibold text-green-600">{{ number_format($item['subtotal'], 2) }} Bs</td>
                                <td class="border px-4 py-2 text-center">
                                    <button wire:click="quitarProducto({{ $item['id'] }})"
                                            class="text-red-500 hover:underline text-sm">
                                        Quitar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Total y Guardar --}}
        <div class="flex justify-between items-center mt-6">
            <h3 class="text-xl font-bold text-indigo-700">Total: {{ number_format($total, 2) }} Bs</h3>
            <button wire:click="guardarVenta"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded transition">
                Guardar Venta
            </button>
        </div>
    @else
        <p class="text-gray-500 mt-6">No hay productos agregados aún.</p>
    @endif
</div>
