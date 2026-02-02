@extends('layouts.app')

@section('content')
<style>
    .payment-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .payment-history-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .payment-history-table th {
        background: #f9fafb;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
    }

    .payment-history-table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .payment-history-table tr:hover {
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

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: #f9fafb;
        border-radius: 0.5rem;
    }

    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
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

<div class="payment-container">
    <a href="{{ route('dashboard') }}" class="back-link">← Volver al panel</a>

    <h1>Historial de Pagos</h1>
    <p style="color: #666; margin-bottom: 2rem;">Registro de todas tus transacciones y compras de documentos</p>

    @if($purchases->count() > 0)
        <table class="payment-history-table">
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                    <th>Estado de Pago</th>
                    <th>Estado Acceso</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                    <tr>
                        <td>
                            <strong>{{ $purchase->document->title }}</strong><br>
                            <small style="color: #999;">v{{ $purchase->document->version }}</small>
                        </td>
                        <td><strong>${{ number_format($purchase->price, 2) }}</strong></td>
                        <td>{{ $purchase->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge badge-{{ $purchase->status }}">
                                @if($purchase->status === 'pending')
                                    Pendiente
                                @elseif($purchase->status === 'approved')
                                    Aprobado
                                @else
                                    Rechazado
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($purchase->isApproved())
                                <span style="color: #10b981; font-weight: 500;">Activo</span>
                            @else
                                <span style="color: #6b7280; font-weight: 500;">Pendiente</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($purchases->hasPages())
            <div style="margin-top: 2rem;">
                {{ $purchases->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-state-icon"></div>
            <h2>No tienes pagos registrados</h2>
            <p>Explora el catálogo y realiza tu primera compra</p>
            <a href="{{ route('documents.catalog') }}" style="display: inline-block; padding: 0.75rem 1.5rem; background: #dc2626; color: white; border-radius: 0.375rem; text-decoration: none;">Ver Catálogo</a>
        </div>
    @endif
</div>
@endsection
