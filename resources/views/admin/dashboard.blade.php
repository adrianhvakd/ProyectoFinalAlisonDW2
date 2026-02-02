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

    .recent-list {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .recent-list h3 {
        margin-bottom: 1rem;
    }

    .recent-item {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.9rem;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-verified {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-rejected {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="sidebar-layout">
    <aside class="admin-sidebar">
        <h3>Panel Admin</h3>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('admin.users') }}">Usuarios</a>
            <a href="{{ route('admin.documents') }}">Documentos</a>
            <a href="{{ route('admin.purchases') }}">Compras</a>
            <a href="{{ route('admin.payments') }}">Pagos</a>
            <a href="{{ route('admin.accesses') }}">Accesos</a>
            <a href="{{ route('admin.audit') }}">Auditoría</a>
            <a href="{{ route('dashboard') }}">← Dashboard Usuario</a>
            <form method="POST" action="{{ route('logout') }}" style="padding: 0;">
                @csrf
                <button type="submit" style="width: 100%; text-align: left; padding: 0.75rem 1rem; background: transparent; border: none; color: #dc2626; cursor: pointer; font-size: 1rem;">🚪 Salir</button>
            </form>
        </nav>
    </aside>

    <main>
        <h1>Panel de Administración</h1>
        <p style="color: #666; margin-bottom: 2rem;">Control total del sistema de documentos normativos</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="value">{{ $stats['total_users'] }}</div>
                <div class="label">Usuarios Totales</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['active_users'] }}</div>
                <div class="label">Usuarios Activos</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['total_documents'] }}</div>
                <div class="label">Documentos</div>
            </div>
            <div class="stat-card">
                <div class="value">${{ number_format($stats['total_sales'], 2) }}</div>
                <div class="label">Ventas Totales</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['pending_payments'] }}</div>
                <div class="label">Pagos Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['verified_payments'] }}</div>
                <div class="label">Pagos Verificados</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['total_accesses'] }}</div>
                <div class="label">Accesos Activos</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="recent-list">
                <h3>📝 Últimos Pagos</h3>
                @forelse($recent_payments as $payment)
                    <div class="recent-item">
                        <div style="font-weight: 500; margin-bottom: 0.25rem;">
                            {{ $payment->purchase->user->name }}
                        </div>
                        <div style="color: #666; font-size: 0.85rem; margin-bottom: 0.25rem;">
                            {{ $payment->purchase->document->title }}
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span>${{ number_format($payment->amount, 2) }}</span>
                            <span class="badge badge-{{ $payment->status === 'pending' ? 'pending' : ($payment->status === 'verified' ? 'verified' : 'rejected') }}">
                                {{ $payment->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div style="color: #999; padding: 1rem; text-align: center;">No hay pagos recientes</div>
                @endforelse
            </div>

            <div class="recent-list">
                <h3>👤 Últimos Registros</h3>
                @forelse($recent_registrations as $user)
                    <div class="recent-item">
                        <div style="font-weight: 500; margin-bottom: 0.25rem;">
                            {{ $user->name }}
                        </div>
                        <div style="color: #666; font-size: 0.85rem; margin-bottom: 0.25rem;">
                            {{ $user->email }}
                        </div>
                        <div style="font-size: 0.85rem; color: #999;">
                            {{ $user->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                @empty
                    <div style="color: #999; padding: 1rem; text-align: center;">No hay registros recientes</div>
                @endforelse
            </div>
        </div>
    </main>
</div>
@endsection
