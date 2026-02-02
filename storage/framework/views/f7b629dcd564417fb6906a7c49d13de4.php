

<?php $__env->startSection('content'); ?>
<style>
    .hero {
        background: linear-gradient(135deg, #dc2626 0%, #1f2937 100%);
        color: #1f2937;
        padding: 4rem 0;
        border-radius: 0.5rem;
        margin-bottom: 3rem;
    }

    .hero h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .hero p {
        font-size: 1.1rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .benefits {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin: 3rem 0;
    }

    .benefit-card {
        background: #f9fafb;
        padding: 2rem;
        border-radius: 0.5rem;
        text-align: center;
    }

    .benefit-card .icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .benefit-card h3 {
        margin-bottom: 0.5rem;
    }

    .documents-preview {
        margin: 3rem 0;
    }

    .documents-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .document-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        transition: all 0.3s;
    }

    .document-card:hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .document-card .title {
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .document-card .meta {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 1rem;
    }

    .document-card .badge {
        display: inline-block;
        background: #dbeafe;
        color: #1e40af;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.8rem;
    }

    .cta-section {
        background: #f9fafb;
        padding: 3rem;
        border-radius: 0.5rem;
        text-align: center;
        margin: 3rem 0;
    }

    .cta-section h2 {
        margin-bottom: 1rem;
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
        transition: background 0.3s;
    }

    .btn:hover {
        background: #b91c1c;
    }

    .btn-secondary {
        background: #1f2937;
    }

    .btn-secondary:hover {
        background: #111827;
    }
</style>

<div class="hero">
    <h1>Acceso Digital a Normas ISO y Estándares Internacionales</h1>
    <p>Obtén documentos normativos actualizados, verificados y seguros en una única plataforma</p>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('register')); ?>" class="btn" style="margin-right: 1rem;">Registrarse</a>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary">Iniciar sesión</a>
    <?php else: ?>
        <a href="<?php echo e(route('documents.catalog')); ?>" class="btn">Ver catálogo completo</a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<div class="benefits">
    <div class="benefit-card">
        <h3>Acceso Seguro</h3>
        <p>Autenticación robusta y control granular de accesos</p>
    </div>
    <div class="benefit-card">
        <h3>Documentos Actualizados</h3>
        <p>Normas ISO y estándares en su versión más reciente</p>
    </div>
    <div class="benefit-card">
        <h3>Compra Flexible</h3>
        <p>Acceso individual o paquetes a tu medida</p>
    </div>
    <div class="benefit-card">
        <h3>Descargas Rápidas</h3>
        <p>Descarga inmediata después de la verificación</p>
    </div>
</div>

<div class="documents-preview">
    <h2>Catálogo Destacado</h2>
    <p style="color: #666; margin-bottom: 2rem;">Explora algunos de nuestros documentos más solicitados</p>
    
    <div class="documents-grid">
        <div class="document-card">
            <div class="title">ISO 27001:2022</div>
            <div class="meta">Seguridad de la Información - v7.1</div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">Estándar internacional para sistemas de gestión de seguridad de la información</p>
            <div class="badge">Requiere compra</div>
        </div>
        <div class="document-card">
            <div class="title">ISO 9001:2015</div>
            <div class="meta">Gestión de Calidad - v6.2</div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">Requisitos de sistemas de gestión de calidad para cualquier organización</p>
            <div class="badge">Requiere compra</div>
        </div>
        <div class="document-card">
            <div class="title">ISO 14001:2015</div>
            <div class="meta">Gestión Ambiental - v5.0</div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">Estándar para sistemas de gestión ambiental</p>
            <div class="badge">Requiere compra</div>
        </div>
        <div class="document-card">
            <div class="title">ISO 45001:2018</div>
            <div class="meta">Seguridad y Salud Ocupacional - v4.3</div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">Requisitos para sistemas de gestión de seguridad y salud ocupacional</p>
            <div class="badge">Requiere compra</div>
        </div>
        <div class="document-card">
            <div class="title">ISO 50001:2018</div>
            <div class="meta">Gestión de Energía - v3.1</div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">Estándar para sistemas de gestión de la energía</p>
            <div class="badge">Requiere compra</div>
        </div>
        <div class="document-card">
            <div class="title">ISO 26262:2018</div>
            <div class="meta">Seguridad Funcional - v2.0</div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">Seguridad funcional de sistemas eléctricos/electrónicos</p>
            <div class="badge">Requiere compra</div>
        </div>
    </div>
</div>

<div class="cta-section">
    <h2>¿Listo para comenzar?</h2>
    <p style="margin-bottom: 1.5rem; color: #666;">Accede a nuestro catálogo completo de documentos normativos</p>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('register')); ?>" class="btn">Crear cuenta ahora</a>
    <?php else: ?>
        <a href="<?php echo e(route('documents.catalog')); ?>" class="btn">Ver todos los documentos</a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\proyecto\proyecto\resources\views/landing.blade.php ENDPATH**/ ?>