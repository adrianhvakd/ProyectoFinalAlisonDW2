<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_id',
        'price',
        'status',
        'purchased_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'purchased_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * Relación: Una compra pertenece a un usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Una compra pertenece a un documento
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Relación: Una compra tiene un pago
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Verificar si la compra está aprobada
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Marcar como aprobada
     */
    public function approve()
    {
        $this->update(['status' => self::STATUS_APPROVED]);
        
        return $this;
    }

    /**
     * Marcar como rechazada
     */
    public function reject()
    {
        $this->update(['status' => self::STATUS_REJECTED]);
        
        return $this;
    }
}
