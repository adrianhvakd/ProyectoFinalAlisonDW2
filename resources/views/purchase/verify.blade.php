<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Compra</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen py-8 px-4">
        <div class="max-w-md mx-auto">
            <!-- Card de verificación -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Header con gradiente rojo/negro -->
                <div class="bg-gradient-to-r from-red-600 to-gray-900 px-6 py-8">
                    <h1 class="text-2xl font-bold text-white text-center">✓ Verificación</h1>
                    <p class="text-red-100 text-center mt-2">Compra #{{ $purchase->id }}</p>
                </div>

                <!-- Contenido -->
                <div class="p-6 space-y-4">
                    <!-- Documento -->
                    <div class="border-b pb-4">
                        <p class="text-sm text-gray-600">Documento</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $document->title ?? 'N/A' }}</p>
                    </div>

                    <!-- Precio -->
                    <div class="border-b pb-4">
                        <p class="text-sm text-gray-600">Monto</p>
                        <p class="text-lg font-semibold text-red-600">${{ number_format($purchase->price, 2) }}</p>
                    </div>

                    <!-- Estado de pago -->
                    <div class="border-b pb-4">
                        <p class="text-sm text-gray-600">Estado de Pago</p>
                        <div class="mt-2 flex items-center">
                            @if ($payment && $payment->status === 'verified')
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                    ✓ Verificado
                                </span>
                            @elseif ($payment && $payment->status === 'pending')
                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">
                                    ⏳ En revisión
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold">
                                    Pendiente
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Fecha de compra -->
                    <div class="border-b pb-4">
                        <p class="text-sm text-gray-600">Fecha</p>
                        <p class="text-gray-900">{{ $purchase->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <!-- Referencia -->
                    <div>
                        <p class="text-sm text-gray-600">Referencia</p>
                        <p class="text-sm font-mono bg-gray-100 px-3 py-2 rounded text-gray-900">{{ $purchase->id }}</p>
                    </div>
                </div>

                <!-- Footer con botón -->
                <div class="bg-gray-50 px-6 py-4 border-t">
                    <a href="/" class="block w-full text-center bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded transition">
                        Inicio
                    </a>
                </div>
            </div>

            <!-- Nota informativa -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>Nota:</strong> Esta es una verificación de compra. Guarda esta página para tu registro.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
