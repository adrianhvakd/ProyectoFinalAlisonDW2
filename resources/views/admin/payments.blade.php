@extends('layouts.app')

@section('content')
<style>
    .sidebar-layout {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 2rem;
    }

    .admin-sidebar {
        background: #f9fafb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        height: fit-content;
    }

    .admin-sidebar h3 {
        margin-bottom: 1rem;
        color: #1f2937;
    }

    .admin-sidebar nav {
        display: flex;
        flex-direction: column;
    }

    .admin-sidebar a {
        padding: 0.75rem 1rem;
        text-decoration: none;
        color: #333;
        border-radius: 0.375rem;
        margin-bottom: 0.5rem;
        transition: all 0.2s;
    }

    .admin-sidebar a:hover, .admin-sidebar a.active {
        background: #dc2626;
        color: white;
    }
</style>

<div class="sidebar-layout">
    <aside class="admin-sidebar">
        <h3>Panel Admin</h3>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Usuarios</a>
            <a href="{{ route('admin.documents') }}">Documentos</a>
            <a href="{{ route('admin.purchases') }}">Compras</a>
            <a href="{{ route('admin.payments') }}" class="active">Pagos</a>
            <a href="{{ route('admin.accesses') }}">Accesos</a>
            <a href="{{ route('admin.audit') }}">Auditoría</a>
            <a href="{{ route('dashboard') }}">← Dashboard Usuario</a>
            <form method="POST" action="{{ route('logout') }}" style="padding: 0;">
                @csrf
                <button type="submit" style="width: 100%; text-align: left; padding: 0.75rem 1rem; background: transparent; border: none; color: #dc2626; cursor: pointer; font-size: 1rem;">Salir</button>
            </form>
        </nav>
    </aside>

    <main>
        <h1>Verificación de Pagos</h1>
        <p style="color: #666; margin-bottom: 2rem;">Revisar y validar comprobantes de pago QR de compras de documentos</p>

        @livewire('Admin.PaymentVerification')
    </main>
</div>
@endsection
