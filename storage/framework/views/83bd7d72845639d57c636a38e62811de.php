<div>
    <style>
        .purchase-container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 2rem;
        }

        .back-link {
            color: #1e40af;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .document-info {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-table {
            width: 100%;
            font-size: 0.95rem;
        }

        .info-table tr {
            border: none;
        }

        .info-table td {
            padding: 0.75rem 0;
        }

        .info-table td:first-child {
            color: #666;
            width: 30%;
        }

        .info-table td:last-child {
            font-weight: 500;
        }

        .info-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .price-display {
            font-size: 2.5rem;
            color: #dc2626;
            font-weight: bold;
            margin: 1.5rem 0;
            text-align: center;
        }

        .qr-section {
            text-align: center;
            margin: 2rem 0;
            padding: 2rem;
            background: #f9fafb;
            border-radius: 0.5rem;
        }

        .qr-section h3 {
            margin-top: 0;
            color: #1f2937;
        }

        .qr-code {
            background: white;
            width: 250px;
            height: 250px;
            margin: 0 auto;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            border: 2px dashed #d1d5db;
        }

        .instructions {
            background: #dbeafe;
            border-left: 4px solid #1e40af;
            padding: 1.5rem;
            border-radius: 0.375rem;
            margin: 2rem 0;
        }

        .instructions h4 {
            margin-top: 0;
            color: #1e40af;
        }

        .instructions ol {
            margin: 0;
            padding-left: 1.5rem;
            color: #333;
        }

        .instructions li {
            margin-bottom: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #1f2937;
        }

        .form-group input[type="file"] {
            width: 100%;
            padding: 0.75rem;
            border: 2px dashed #d1d5db;
            border-radius: 0.375rem;
            background: #f9fafb;
            cursor: pointer;
        }

        .form-group small {
            color: #666;
            display: block;
            margin-top: 0.5rem;
        }

        .submit-btn {
            width: 100%;
            padding: 0.875rem;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 0.375rem;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .submit-btn:hover:not(:disabled) {
            background: #1e40af;
        }

        .submit-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .note {
            margin-top: 2rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            color: #666;
            border-left: 4px solid #6b7280;
        }

        .error-message {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        .success-message {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }
    </style>

    <a href="<?php echo e(route('documents.catalog')); ?>" class="back-link">← Volver al catálogo</a>

    <div class="purchase-container">
        <h1 style="margin-top: 0;"><?php echo e($document->title); ?></h1>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="success-message">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="error-message">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="document-info">
            <table class="info-table">
                <tr>
                    <td>Versión:</td>
                    <td><?php echo e($document->version); ?></td>
                </tr>
                <tr>
                    <td>Categoría:</td>
                    <td><?php echo e($document->category); ?></td>
                </tr>
                <tr>
                    <td>Descripción:</td>
                    <td><?php echo e($document->description); ?></td>
                </tr>
            </table>

            <div class="price-display">$<?php echo e(number_format($purchase->price, 2)); ?></div>
        </div>

        <div class="qr-section">
            <h3>📱 Código QR de Pago</h3>
            <div class="qr-code">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($qrUrl): ?>
                    <img src="<?php echo e($qrUrl); ?>" alt="QR de pago" style="width:100%; height:100%; object-fit:contain;">
                <?php else: ?>
                    <p style="text-align: center; color: #999; padding: 2rem;">Error al generar QR</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <p style="margin: 1rem 0 0 0; color: #666; font-size: 0.9rem;">Escanea para verificar tu compra</p>
        </div>

        <div class="instructions">
            <h4>📋 Instrucciones de Pago</h4>
            <ol>
                <li><strong>Escanea</strong> el código QR con tu billetera digital</li>
                <li><strong>Realiza</strong> el pago de $<?php echo e(number_format($purchase->price, 2)); ?></li>
                <li><strong>Guarda</strong> el comprobante de pago (captura o PDF)</li>
                <li><strong>Sube</strong> la imagen del comprobante a continuación</li>
                <li><strong>Espera</strong> la verificación (recibe notificación por email)</li>
            </ol>
        </div>

        <form action="<?php echo e(route('receipt.store', $purchase)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="receipt">📸 Subir Comprobante de Pago</label>
                <input 
                    type="file" 
                    id="receipt" 
                    name="receipt" 
                    accept=".jpg,.jpeg,.png,.gif,.webp,image/*"
                    required
                >
                <small>Formatos aceptados: JPG, PNG, GIF, WebP (máx 5MB)</small>
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['receipt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div style="color: #dc2626; margin-top: 0.5rem; font-size: 0.875rem;">
                        <strong>⚠️ <?php echo e($message); ?></strong>
                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <div id="preview" style="margin-top: 1rem; display: none;">
                    <img id="previewImg" alt="Preview" style="max-width: 200px; border-radius: 0.375rem;">
                    <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #059669;">✓ Archivo listo para enviar</p>
                </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                Enviar Comprobante
            </button>
        </form>

        <script>
            document.getElementById('receipt').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.getElementById('previewImg').src = event.target.result;
                        document.getElementById('preview').style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>

        <div class="note">
            <strong>ℹ️ Nota importante:</strong> Tu comprobante será revisado por nuestro equipo de administración en un plazo de 24-48 horas. 
            Recibirás una notificación por email a <strong><?php echo e(auth()->user()->email); ?></strong> una vez sea verificado. 
            Una vez aprobado, podrás descargar el documento inmediatamente.
        </div>
    </div>
</div>
<?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/livewire/purchase-form.blade.php ENDPATH**/ ?>