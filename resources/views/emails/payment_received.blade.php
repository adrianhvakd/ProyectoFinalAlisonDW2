<div style="font-family: Arial, Helvetica, sans-serif; color: #111;">
    <h2>Nuevo comprobante de pago recibido</h2>

    <p>Se ha recibido un nuevo comprobante de pago para la compra:</p>

    <ul>
        <li><strong>Usuario:</strong> {{ $purchase->user->name }} ({{ $purchase->user->email }})</li>
        <li><strong>Documento:</strong> {{ $purchase->document->title }}</li>
        <li><strong>Precio:</strong> ${{ number_format($purchase->price, 2) }}</li>
        <li><strong>Estado de la compra:</strong> {{ $purchase->status }}</li>
        <li><strong>Pago:</strong> {{ $payment->status }}</li>
    </ul>

    <p>Puedes revisar el comprobante y verificarlo desde el panel de administración:</p>

    <p><a href="{{ url('/admin/payments') }}">Ir al panel de pagos</a></p>

    @if($payment->receipt_path)
        <p>Comprobante: <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank">Ver comprobante</a></p>
    @endif

    <p>Este correo se ha generado automáticamente.</p>
</div>