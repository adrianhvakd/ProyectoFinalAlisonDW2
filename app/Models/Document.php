<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'version',
        'price',
        'file_path',
        'file_size',
        'published_at',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'published_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relación: Un documento tiene muchas compras
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Relación: Un documento tiene muchos accesos
     */
    public function accesses(): HasMany
    {
        return $this->hasMany(DocumentAccess::class);
    }

    /**
     * Obtener documentos activos
     */
    public static function active()
    {
        return self::where('is_active', true)->where('published_at', '<=', now());
    }

    /**
     * Obtener documentos por categoría
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Obtener documentos con búsqueda
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('description', 'like', "%{$search}%");
    }
}
