<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Productos') }}
        </h2>

        <div class="flex items-center space-x-2">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Buscar por nombre..."
                class="px-3 py-1.5 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            />

            <button
                type="button"
                wire:click="$set('search', '')"
                class="px-4 py-1.5 bg-blue-600 text-white rounded shadow hover:bg-blue-700 transition"
            >
                Buscar</button>
        </div>
    </div>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg px-4 py-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                @forelse($productos as $producto)
                    <div class="bg-gray-50 rounded-lg shadow hover:shadow-lg transition duration-300">
                        <div class="p-4 flex flex-col h-full items-center">
                            <h3 class="text-lg font-bold text-gray-800">{{ $producto->nombre }}</h3>
                            <img src="http://localhost:8090/uploads/{{ $producto->imagen }}" alt="Imagen del producto" width="200" class="my-3 rounded shadow">
                            <p class="text-sm text-gray-600 mt-1"><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
                            <p class="text-sm text-gray-600 mt-1"><strong>Cantidad:</strong> {{ $producto->cantidad }}</p>
                            <p class="text-sm text-gray-600"><strong>Precio:</strong> Bs {{ number_format($producto->precio, 2, ',', '.') }}</p>
                            <p class="mt-2 text-sm">
                                <strong>Estado:</strong>
                                @if($producto->estado === 'Activo')
                                    <span class="text-green-600 font-semibold">Activo</span>
                                @else
                                    <span class="text-red-600 font-semibold">Inactivo</span>
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-gray-600">No se encontraron productos.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
