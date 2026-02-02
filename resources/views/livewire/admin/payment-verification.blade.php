<div>
    <style>
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .payment-table th {
            background: #f9fafb;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #e5e7eb;
        }

        .payment-table td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .payment-table tr:hover {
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

        .badge-verified {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.9rem;
            margin-right: 0.5rem;
        }

        .btn-verify {
            background: #10b981;
            color: white;
        }

        .btn-verify:hover {
            background: #059669;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
        }

        .btn-reject:hover {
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
                <option value="pending">Pendientes</option>
                <option value="verified">Verificados</option>
                <option value="rejected">Rechazados</option>
                <option value="all">Todos</option>
            </select>
        </div>
    </div>

    <table class="payment-table">
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Documento</th>
                <th>Monto</th>
                <th>Estado</th>
                <th>Comprobante</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>
                        <strong>{{ $payment->purchase->user->name }}</strong><br>
                        <small style="color: #999;">{{ $payment->purchase->user->email }}</small>
                    </td>
                    <td>{{ $payment->purchase->document->title }}</td>
                    <td><strong>${{ number_format($payment->amount, 2) }}</strong></td>
                    <td>
                        <span class="badge badge-{{ $payment->status }}">
                            {{ $payment->status }}
                        </span>
                    </td>
                    <td>
                        @if($payment->receipt_path)
                            <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" style="color: #1e40af; text-decoration: none;">📄 Ver</a>
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                    <td>
                        @if($payment->status === 'pending')
                            <button wire:click="verifyPayment({{ $payment->id }})" class="btn btn-verify">✓ Verificar</button>
                            <button wire:click="rejectPayment({{ $payment->id }})" class="btn btn-reject">✕ Rechazar</button>
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: #999;">
                        No hay pagos para mostrar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($payments->hasPages())
        <div style="margin-top: 2rem;">
            {{ $payments->links() }}
        </div>
    @endif
</div>
