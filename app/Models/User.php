<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';

    /**
     * Relación: Un usuario tiene muchas compras
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Relación: Un usuario tiene muchos accesos a documentos
     */
    public function documentAccesses(): HasMany
    {
        return $this->hasMany(DocumentAccess::class);
    }

    /**
     * Relación: Un usuario tiene muchas auditorías
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Verificar si es administrador
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Verificar si es usuario regular
     */
    public function isRegularUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    /**
     * Verificar si está activo
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Obtener documentos comprados por el usuario
     */
    public function purchasedDocuments()
    {
        return $this->hasManyThrough(
            Document::class,
            Purchase::class,
            'user_id',
            'id',
            'id',
            'document_id'
        )->where('purchases.status', Purchase::STATUS_APPROVED);
    }

    /**
     * Verificar acceso a un documento específico
     */
    public function hasAccessToDocument(Document $document): bool
    {
        if (!$this->isActive()) {
            return false;
        }

        $access = $this->documentAccesses()
            ->where('document_id', $document->id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('revoked_at')
                      ->orWhere('revoked_at', '>', now());
            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->first();

        return $access !== null;
    }

    /**
     * Desactivar usuario
     */
    public function deactivate()
    {
        $this->update(['is_active' => false]);
        
        // Revocar todos los accesos
        $this->documentAccesses()
             ->where('is_active', true)
             ->update(['is_active' => false, 'revoked_at' => now()]);

        return $this;
    }

    /**
     * Reactivar usuario
     */
    public function reactivate()
    {
        $this->update(['is_active' => true]);
        
        return $this;
    }
}
