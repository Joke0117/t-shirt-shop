<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Siempre debe existir la categoría por defecto
        Category::firstOrCreate(
            ['id' => 1], // nos aseguramos que siempre sea el ID 1
            [
                'name' => 'Sin categoría',
                'description' => 'Categoría asignada por defecto'
            ]
        );

        // ✅ Ya no se crean ligas de ejemplo
        // Tus categorías normales se administran SOLO desde el CRUD
    }
}