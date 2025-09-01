<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camiseta extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'equipo',
        'precio',
        'talla',
        'stock',
        'imagen_path',
        'is_active',
    ];

    /**
     * Relación polimórfica con Product
     */
    public function product()
    {
        return $this->morphOne(Product::class, 'productable');
    }

    /**
     * Scope para camisetas activas
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}