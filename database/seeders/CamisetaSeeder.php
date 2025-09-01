<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CamisetaSeeder extends Seeder
{
    public function run(): void
    {
        // Solo aseguramos que exista la categoría "Camisetas"
        Category::firstOrCreate(['name' => 'Camisetas']);

        // 👇 Ya no insertamos camisetas de ejemplo.
        // Ahora las camisetas se crean manualmente desde el sistema (CRUD).
    }
}