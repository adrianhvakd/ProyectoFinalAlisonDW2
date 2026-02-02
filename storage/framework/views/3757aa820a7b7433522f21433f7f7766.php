<div style="font-family: Arial, Helvetica, sans-serif; color: #111;">
    <h2>Nuevo comprobante de pago recibido</h2>

    <p>Se ha recibido un nuevo comprobante de pago para la compra:</p>

    <ul>
        <li><strong>Usuario:</strong> <?php echo e($purchase->user->name); ?> (<?php echo e($purchase->user->email); ?>)</li>
        <li><strong>Documento:</strong> <?php echo e($purchase->document->title); ?></li>
        <li><strong>Precio:</strong> $<?php echo e(number_format($purchase->price, 2)); ?></li>
        <li><strong>Estado de la compra:</strong> <?php echo e($purchase->status); ?></li>
        <li><strong>Pago:</strong> <?php echo e($payment->status); ?></li>
    </ul>

    <p>Puedes revisar el comprobante y verificarlo desde el panel de administración:</p>

    <p><a href="<?php echo e(url('/admin/payments')); ?>">Ir al panel de pagos</a></p>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment->receipt_path): ?>
        <p>Comprobante: <a href="<?php echo e(asset('storage/' . $payment->receipt_path)); ?>" target="_blank">Ver comprobante</a></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <p>Este correo se ha generado automáticamente.</p>
</div><?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/emails/payment_received.blade.php ENDPATH**/ ?>