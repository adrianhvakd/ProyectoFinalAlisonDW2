<div>
    <style>
        .access-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .access-table th {
            background: #f9fafb;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #e5e7eb;
        }

        .access-table td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .access-table tr:hover {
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

        .badge-revoked {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-revoke {
            padding: 0.5rem 1rem;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-revoke:hover {
            background: #dc2626;
        }

        .filters {
            background: white;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .filters input, .filters select {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }
    </style>

    <div class="filters">
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Buscar usuario</label>
            <input type="text" wire:model.live="search" placeholder="Nombre o email...">
        </div>
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem;">Estado</label>
            <select wire:model.live="status">
                <option value="active">Acceso Activo</option>
                <option value="revoked">Acceso Revocado</option>
            </select>
        </div>
    </div>

    <table class="access-table">
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Documento</th>
                <th>Fecha de Acceso</th>
                <th>Vencimiento</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($accesses as $access)
                <tr>
                    <td>
                        <strong>{{ $access->user->name }}</strong><br>
                        <small style="color: #999;">{{ $access->user->email }}</small>
                    </td>
                    <td>{{ $access->document->title }}</td>
                    <td>{{ $access->granted_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($access->expires_at)
                            {{ $access->expires_at->format('d/m/Y') }}
                        @else
                            <span style="color: #999;">Sin límite</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $access->is_active && !$access->revoked_at ? 'active' : 'revoked' }}">
                            {{ $access->is_active && !$access->revoked_at ? 'Activo' : 'Revocado' }}
                        </span>
                    </td>
                    <td>
                        @if($access->is_active && !$access->revoked_at)
                            <button wire:click="revokeAccess({{ $access->id }})" class="btn-revoke">Revocar</button>
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: #999;">
                        No hay accesos para mostrar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($accesses->hasPages())
        <div style="margin-top: 2rem;">
            {{ $accesses->links() }}
        </div>
    @endif
</div>
