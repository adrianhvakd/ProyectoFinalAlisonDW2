

<?php $__env->startSection('content'); ?>
<style>
    .dashboard-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 2rem;
    }

    .sidebar {
        background: #f9fafb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        height: fit-content;
    }

    .sidebar nav {
        display: flex;
        flex-direction: column;
    }

    .sidebar a {
        padding: 0.75rem 1rem;
        text-decoration: none;
        color: #333;
        border-radius: 0.375rem;
        margin-bottom: 0.5rem;
        transition: background 0.2s;
    }

    .sidebar a:hover, .sidebar a.active {
        background: #1e40af;
        color: white;
    }

    .main-content {
        flex: 1;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        text-align: center;
    }

    .stat-card .value {
        font-size: 2rem;
        font-weight: bold;
        color: #dc2626;
    }

    .stat-card .label {
        color: #666;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: #dc2626;
        color: white;
        border-radius: 0.375rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn:hover {
        background: #1e40af;
    }
</style>

<div class="dashboard-container">
    <aside class="sidebar">
        <h3 style="margin-bottom: 1rem;">Menú</h3>
        <nav>
            <a href="<?php echo e(route('dashboard')); ?>" class="active">Inicio</a>
            <a href="<?php echo e(route('documents.catalog')); ?>">Catálogo</a>
            <a href="<?php echo e(route('documents.my')); ?>">Mis Documentos</a>
            <a href="<?php echo e(route('payments.history')); ?>">Historial de Pagos</a>
            <a href="<?php echo e(route('profile.show')); ?>">Perfil</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="padding: 0;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="width: 100%; text-align: left; padding: 0.75rem 1rem; background: transparent; border: none; color: #dc2626; cursor: pointer; font-size: 1rem;">Cerrar sesión</button>
            </form>
        </nav>
    </aside>

    <main class="main-content">
        <h1>Bienvenido, <?php echo e(auth()->user()->name); ?>!</h1>
        <p style="color: #666; margin-bottom: 2rem;">Panel de control central de documentos normativos</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="value"><?php echo e($stats['total_documents']); ?></div>
                <div class="label">Documentos Comprados</div>
            </div>
            <div class="stat-card">
                <div class="value"><?php echo e($stats['pending_payments']); ?></div>
                <div class="label">Pagos Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="value">$<?php echo e(number_format($stats['total_spent'], 2)); ?></div>
                <div class="label">Inversión Total</div>
            </div>
        </div>

        <div class="btn-group">
            <a href="<?php echo e(route('documents.catalog')); ?>" class="btn">Ver Catálogo Completo</a>
            <a href="<?php echo e(route('documents.my')); ?>" class="btn" style="background: #6b7280;">Mis Documentos</a>
        </div>

        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 2rem;">
            <h2 style="margin-bottom: 1rem;">Información de Cuenta</h2>
            <table style="width: 100%; font-size: 0.9rem;">
                <tr>
                    <td style="padding: 0.5rem; color: #666;">Email:</td>
                    <td style="padding: 0.5rem;"><strong><?php echo e(auth()->user()->email); ?></strong></td>
                </tr>
                <tr style="background: #f9fafb;">
                    <td style="padding: 0.5rem; color: #666;">Teléfono:</td>
                    <td style="padding: 0.5rem;"><strong><?php echo e(auth()->user()->phone ?? 'No proporcionado'); ?></strong></td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem; color: #666;">Estado:</td>
                    <td style="padding: 0.5rem;">
                        <strong style="color: <?php echo e(auth()->user()->is_active ? '#10b981' : '#dc2626'); ?>;">
                            <?php echo e(auth()->user()->is_active ? 'Activo' : 'Inactivo'); ?>

                        </strong>
                    </td>
                </tr>
                <tr style="background: #f9fafb;">
                    <td style="padding: 0.5rem; color: #666;">Último acceso:</td>
                    <td style="padding: 0.5rem;"><strong><?php echo e(auth()->user()->last_login_at?->format('d/m/Y H:i') ?? 'Primera sesión'); ?></strong></td>
                </tr>
            </table>
        </div>
    </main>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/dashboard/index.blade.php ENDPATH**/ ?>