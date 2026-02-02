<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_id',
        'granted_at',
        'expires_at',
        'is_active',
        'revoked_at',
    ];

    protected $casts = [
        'granted_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'revoked_at' => 'datetime',
    ];

    /**
     * Relación: Un acceso pertenece a un usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Un acceso pertenece a un documento
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Verificar si el acceso es válido
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->revoked_at !== null) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Revocar acceso
     */
    public function revoke()
    {
        $this->update([
            'is_active' => false,
            'revoked_at' => now(),
        ]);

        return $this;
    }

    /**
     * Obtener accesos válidos
     */
    public static function valid()
    {
        return self::where('is_active', true)
                   ->where(function ($query) {
                       $query->whereNull('revoked_at')
                             ->orWhere('revoked_at', '>', now());
                   })
                   ->where(function ($query) {
                       $query->whereNull('expires_at')
                             ->orWhere('expires_at', '>', now());
                   });
    }
}
