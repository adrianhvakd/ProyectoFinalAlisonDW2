

<?php $__env->startSection('content'); ?>
<style>
    .catalog-layout {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .filter-sidebar {
        background: #f9fafb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        height: fit-content;
        position: sticky;
        top: 1rem;
    }

    .filter-sidebar h3 {
        margin: 0 0 1rem 0;
        font-size: 1.1rem;
    }

    .filter-group {
        margin-bottom: 1rem;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        color: #333;
        font-weight: 500;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.9rem;
    }

    .documents-section {
        flex: 1;
    }

    .documents-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .document-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
        transition: all 0.3s;
    }

    .document-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border-color: #1e40af;
    }

    .card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card-title {
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        color: #1f2937;
    }

    .card-meta {
        font-size: 0.85rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }

    .card-description {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 1rem;
        flex: 1;
    }

    .card-price {
        font-size: 1.3rem;
        font-weight: bold;
        color: #dc2626;
        margin-bottom: 1rem;
    }

    .card-status {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.8rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .status-locked {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-purchased {
        background: #d1fae5;
        color: #065f46;
    }

    .card-actions {
        display: flex;
        gap: 0.5rem;
        flex-direction: column;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1rem;
        background: #dc2626;
        color: white;
        border: none;
        border-radius: 0.375rem;
        text-decoration: none;
        cursor: pointer;
        font-size: 0.9rem;
        text-align: center;
        transition: all 0.3s;
        font-weight: 500;
    }

    .btn:hover {
        background: #1e40af;
    }

    .btn-secondary {
        background: #6b7280;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .empty-state {
        padding: 2rem;
        text-align: center;
        color: #999;
    }
</style>

<div class="catalog-layout">
    <aside class="filter-sidebar">
        <h3>Filtros</h3>
        <div class="filter-group">
            <label>Buscar</label>
            <input type="text" id="search" placeholder="Nombre, categoría..." style="margin-top: 0.5rem;">
        </div>
    </aside>

    <div class="documents-section">
        <h1 style="margin-top: 0;">Catálogo de Documentos</h1>
        <p style="color: #666; margin-bottom: 2rem;">Explora nuestro catálogo completo de normas ISO y estándares internacionales</p>

        <div class="documents-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = \App\Models\Document::active()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="document-card">
                    <div class="card-body">
                        <div class="card-title"><?php echo e($document->title); ?></div>
                        <div class="card-meta"><?php echo e($document->category); ?> - v<?php echo e($document->version); ?></div>
                        
                        <p class="card-description">
                            <?php echo e(Str::limit($document->description, 100)); ?>

                        </p>

                        <div class="card-price">$<?php echo e(number_format($document->price, 2)); ?></div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasAccessToDocument($document)): ?>
                                <div class="card-status status-purchased">✓ Acceso disponible</div>
                                <div class="card-actions">
                                    <a href="<?php echo e(route('documents.show', $document)); ?>" class="btn">Ver Documento</a>
                                    <a href="<?php echo e(route('documents.download', $document)); ?>" class="btn btn-secondary">Descargar</a>
                                </div>
                            <?php else: ?>
                                <div class="card-status status-locked">Sin acceso</div>
                                <a href="<?php echo e(route('documents.purchase', $document)); ?>" class="btn">Comprar acceso</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php else: ?>
                            <div class="card-status status-locked">Requiere login</div>
                            <a href="<?php echo e(route('login')); ?>" class="btn">Iniciar sesión</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <p style="font-size: 1.1rem;">No se encontraron documentos</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/documents/catalog.blade.php ENDPATH**/ ?>