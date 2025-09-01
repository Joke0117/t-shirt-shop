<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('camisetas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('equipo');
            $table->decimal('precio', 10, 2);
            $table->string('talla')->nullable();
            $table->integer('stock')->default(0);
            $table->string('imagen_path')->nullable();

            // 🔹 Relación con categorías (opcional, nullOnDelete)
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('camisetas');
    }
};