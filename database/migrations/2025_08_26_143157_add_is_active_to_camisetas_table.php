<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('camisetas', function (Blueprint $table) {
            if (!Schema::hasColumn('camisetas', 'is_active')) {
                $table->boolean('is_active')->default(1)->after('stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('camisetas', function (Blueprint $table) {
            if (Schema::hasColumn('camisetas', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};