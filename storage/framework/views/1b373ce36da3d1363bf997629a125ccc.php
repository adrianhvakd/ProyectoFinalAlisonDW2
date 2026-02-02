

<?php $__env->startSection('content'); ?>
<style>
    .my-documents-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .documents-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .documents-table th {
        background: #f9fafb;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
    }

    .documents-table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .documents-table tr:hover {
        background: #f9fafb;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .badge-active {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-expired {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: #dc2626;
        color: white;
        border: none;
        border-radius: 0.375rem;
        text-decoration: none;
        cursor: pointer;
        font-size: 0.9rem;
        margin-right: 0.5rem;
    }

    .btn:hover {
        background: #b91c1c;
    }

    .btn-secondary {
        background: #6b7280;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: #f9fafb;
        border-radius: 0.5rem;
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #666;
        margin-bottom: 1.5rem;
    }
</style>

<div class="my-documents-container">
    <h1>Mis Documentos Comprados</h1>
    <p style="color: #666; margin-bottom: 2rem;">Documentos adquiridos y disponibles para su consulta</p>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($purchases->count() > 0): ?>
        <table class="documents-table">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Categoría</th>
                    <th>Fecha de Compra</th>
                    <th>Precio Pagado</th>
                    <th>Estado de Acceso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong><?php echo e($purchase->document->title); ?></strong><br>
                            <small style="color: #999;">v<?php echo e($purchase->document->version); ?></small>
                        </td>
                        <td><?php echo e($purchase->document->category); ?></td>
                        <td><?php echo e($purchase->created_at->format('d/m/Y H:i')); ?></td>
                        <td><strong>$<?php echo e(number_format($purchase->price, 2)); ?></strong></td>
                        <td>
                            <span class="badge badge-active">Activo</span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('documents.show', $purchase->document)); ?>" class="btn">👁️ Ver</a>
                            <a href="<?php echo e(route('documents.download', $purchase->document)); ?>" class="btn btn-secondary">📥 Descargar</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($purchases->hasPages()): ?>
            <div style="margin-top: 2rem;">
                <?php echo e($purchases->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">📚</div>
            <h2>No tienes documentos comprados</h2>
            <p>Explora nuestro catálogo y adquiere los documentos que necesitas</p>
            <a href="<?php echo e(route('documents.catalog')); ?>" class="btn">Ver Catálogo</a>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/documents/my-documents.blade.php ENDPATH**/ ?>