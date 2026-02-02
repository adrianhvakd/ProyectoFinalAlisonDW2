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

    .audit-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .audit-table th {
        background: #f9fafb;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
    }

    .audit-table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.9rem;
    }

    .audit-table tr:hover {
        background: #f9fafb;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.8rem;
        font-weight: 500;
        background: #dbeafe;
        color: #1e40af;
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
            <a href="{{ route('admin.payments') }}">Pagos</a>
            <a href="{{ route('admin.accesses') }}">Accesos</a>
            <a href="{{ route('admin.audit') }}" class="active">Auditoría</a>
            <a href="{{ route('dashboard') }}">← Dashboard Usuario</a>
            <form method="POST" action="{{ route('logout') }}" style="padding: 0;">
                @csrf
                <button type="submit" style="width: 100%; text-align: left; padding: 0.75rem 1rem; background: transparent; border: none; color: #dc2626; cursor: pointer; font-size: 1rem;">Salir</button>
            </form>
        </nav>
    </aside>

    <main>
        <h1>Registro de Auditoría</h1>
        <p style="color: #666; margin-bottom: 2rem;">Trazabilidad completa de todas las acciones en el sistema</p>

        <table class="audit-table">
            <thead>
                <tr>
                    <th>Acción</th>
                    <th>Usuario</th>
                    <th>Modelo</th>
                    <th>Admin</th>
                    <th>IP</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>
                            <span class="badge">{{ $log->action }}</span>
                        </td>
                        <td>
                            @if($log->user)
                                <strong>{{ $log->user->name }}</strong><br>
                                <small style="color: #999;">{{ $log->user->email }}</small>
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td>{{ $log->model_type }} (ID: {{ $log->model_id }})</td>
                        <td>
                            @if($log->admin)
                                {{ $log->admin->name }}
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ $log->ip_address }}</td>
                        <td style="white-space: nowrap;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: #999;">
                            No hay registros de auditoría
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($logs->hasPages())
            <div style="margin-top: 2rem;">
                {{ $logs->links() }}
            </div>
        @endif
    </main>
</div>
@endsection
