

<?php $__env->startSection('content'); ?>
<style>
    .profile-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .profile-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .profile-header {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #dc2626;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }

    .profile-info h1 {
        margin-bottom: 0.5rem;
    }

    .profile-info .role-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: #dbeafe;
        color: #1e40af;
        border-radius: 0.25rem;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .info-row {
        display: grid;
        grid-template-columns: 150px 1fr;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #666;
        font-weight: 500;
    }

    .info-value {
        color: #333;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: #dc2626;
        color: white;
        border: none;
        border-radius: 0.375rem;
        text-decoration: none;
        cursor: pointer;
        font-size: 0.95rem;
        margin-right: 0.5rem;
    }

    .btn:hover {
        background: #b91c1c;
    }

    .btn-danger {
        background: #ef4444;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .back-link {
        color: #1e40af;
        text-decoration: none;
        margin-bottom: 1rem;
        display: inline-block;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="profile-container">
    <a href="<?php echo e(route('dashboard')); ?>" class="back-link">← Volver al panel</a>

    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">👤</div>
            <div class="profile-info">
                <h1><?php echo e(auth()->user()->name); ?></h1>
                <span class="role-badge"><?php echo e(auth()->user()->role === 'admin' ? 'Administrador' : 'Usuario'); ?></span>
            </div>
        </div>

        <div>
            <h2 style="margin-bottom: 1.5rem;">Información de Cuenta</h2>

            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value"><?php echo e(auth()->user()->email); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Teléfono</div>
                <div class="info-value"><?php echo e(auth()->user()->phone ?? 'No proporcionado'); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Estado</div>
                <div class="info-value">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->is_active): ?>
                        <span style="color: #10b981; font-weight: 500;">Activo</span>
                    <?php else: ?>
                        <span style="color: #ef4444; font-weight: 500;">Inactivo</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Miembro desde</div>
                <div class="info-value"><?php echo e(auth()->user()->created_at->format('d de F de Y')); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">Último acceso</div>
                <div class="info-value"><?php echo e(auth()->user()->last_login_at?->format('d/m/Y H:i') ?? 'Primera sesión'); ?></div>
            </div>
        </div>
    </div>

    <div class="profile-card">
        <h2 style="margin-bottom: 1.5rem;">Acciones de Cuenta</h2>
        
        <button class="btn" onclick="alert('Función en desarrollo')">Editar Perfil</button>
        <button class="btn" onclick="alert('Función en desarrollo')">Cambiar Contraseña</button>
        
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
        </form>
    </div>

    <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 1rem; border-radius: 0.375rem; margin-top: 2rem;">
        <strong>⚠️ Zona de Peligro</strong>
        <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
            Si deseas eliminar tu cuenta permanentemente, contacta al administrador.
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/profile/show.blade.php ENDPATH**/ ?>