<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image_path',
        'is_active', // 
    ];

    // Relación con camisetas
    public function camisetas()
    {
        return $this->hasMany(Camiseta::class);
    }

    // Scope para solo activas
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}