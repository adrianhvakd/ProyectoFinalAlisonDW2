<div>
    <style>
        .filter-section {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.85rem;
            font-weight: 500;
            color: #666;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.9rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        th {
            background: #f9fafb;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #e5e7eb;
            font-weight: 600;
            color: #1f2937;
            font-size: 0.9rem;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.9rem;
        }

        tr:hover {
            background: #f9fafb;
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

        .badge-approved {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn {
            padding: 0.25rem 0.75rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .user-info {
            font-size: 0.9rem;
        }

        .user-info strong {
            display: block;
            color: #333;
        }

        .user-info small {
            color: #999;
        }

        .document-info strong {
            display: block;
            color: #333;
        }

        .document-info small {
            color: #999;
        }

        .price {
            font-weight: 600;
            color: #dc2626;
        }

        .action-buttons {
            display: flex;
            gap: 0.25rem;
            flex-wrap: wrap;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
    </style>

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="filter-section">
        <div class="filter-group">
            <label>Buscar por usuario o documento</label>
            <input type="text" wire:model.debounce-300ms="search" placeholder="Nombre, email o documento...">
        </div>

        <div class="filter-group">
            <label>Filtrar por estado</label>
            <select wire:model="status_filter">
                <option value="">Todos los estados</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Documento</th>
                    <th>Precio</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($purchases as $purchase)
                    <tr>
                        <td>
                            <div class="user-info">
                                <strong>{{ $purchase->user->name }}</strong>
                                <small>{{ $purchase->user->email }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="document-info">
                                <strong>{{ $purchase->document->title }}</strong>
                                <small>{{ $purchase->document->category }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="price">${{ number_format($purchase->price, 2) }}</span>
                        </td>
                        <td>
                            {{ $purchase->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ strtolower($purchase->status) }}">
                                {{ $statuses[$purchase->status] ?? $purchase->status }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if ($purchase->status !== 'approved')
                                    <button wire:click="approvePurchase({{ $purchase->id }})" class="btn btn-success">
                                        ✓ Aprobar
                                    </button>
                                @endif
                                @if ($purchase->status !== 'rejected')
                                    <button wire:click="rejectPurchase({{ $purchase->id }})" class="btn btn-danger">
                                        ✗ Rechazar
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 2rem;">
                            No hay compras registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="display: flex; justify-content: center; gap: 0.5rem;">
        {{ $purchases->links('pagination::simple-tailwind') }}
    </div>
</div>
