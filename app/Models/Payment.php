<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\DocumentAccess;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'amount',
        'status',
        'receipt_path',
        'qr_code',
        'paid_at',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    /**
     * Relación: Un pago pertenece a una compra
     */
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * Relación: Un pago fue verificado por un admin
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Verificar pago
     */
    public function verify(User $admin)
    {
        $this->update([
            'status' => self::STATUS_VERIFIED,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        $this->purchase()->update(['status' => Purchase::STATUS_APPROVED]);

        // Crear acceso al documento para el usuario
        DocumentAccess::create([
            'user_id' => $this->purchase->user_id,
            'document_id' => $this->purchase->document_id,
            'granted_at' => now(),
            'is_active' => true,
        ]);

        return $this;
    }

    /**
     * Rechazar pago
     */
    public function reject(User $admin)
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        $this->purchase()->update(['status' => Purchase::STATUS_REJECTED]);

        return $this;
    }

    /**
     * Verificar si está pendiente
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
