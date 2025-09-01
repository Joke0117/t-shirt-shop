<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'price',
        'stock',
        'talla',
        'image_path',
        'category_id',
        'is_active',
        'productable_id',
        'productable_type',
    ];

    /**
     * Relación polimórfica con los productos específicos (ej: Camiseta)
     */
    public function productable()
    {
        return $this->morphTo();
    }

    /**
     * Relación con categoría solo si está activa
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id')
                    ->where('is_active', true); // ⚡ solo categorías activas
    }

    /**
     * Nombre de la categoría o 'Sin categoría'
     */
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'Sin categoría';
    }

    /**
     * Scope para productos activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Generar slug automáticamente si no existe
     */
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name . '-' . uniqid());
            }
        });
    }
}