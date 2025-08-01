<div class="px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Ventas del mes actual</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
        @foreach($ventas as $venta)
            <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
                <div class="mb-4">
                    <p class="text-sm text-gray-500">Fecha: <span class="font-semibold text-gray-800">{{ $venta->created_at->format('d/m/Y') }}</span></p>
                    <h3 class="text-lg font-bold text-indigo-700 mb-2">Cliente: {{ $venta->nombre_cliente }}</h3>
                    <p class="text-gray-600">Vendido por: <span class="font-medium">{{ $venta->user->nombre }}</span></p>
                    <p class="text-gray-600">Monto total: <span class="font-semibold text-green-600">{{ number_format($venta->monto_total, 2) }} Bs</span></p>
                </div>

                <div class="border-t pt-4">
                    <p class="text-sm text-gray-800 font-semibold mb-2">Productos vendidos:</p>
                    <ul class="space-y-2 text-sm text-gray-700 list-disc list-inside">
                        @foreach($venta->detalles as $detalle)
                            <li>
                                <span class="font-medium">{{ $detalle->producto->nombre }}</span> –
                                Cantidad: {{ $detalle->cantidad }},
                                Precio Unitario: {{ number_format($detalle->precio_unitario, 2) }} Bs,
                                Subtotal: <span class="text-green-700">{{ number_format($detalle->subtotal, 2) }} Bs</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>
