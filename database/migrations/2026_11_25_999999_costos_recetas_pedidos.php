<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. order_items: agregar unit_cost (costo histórico al vender)
        if (!Schema::hasColumn('order_items', 'unit_cost')) {
            Schema::table('order_items', function (Blueprint $t) {
                $t->decimal('unit_cost', 10, 4)->default(0)->after('price');
            });
        }

        // 2. recipe_items: agregar unique(product_id, insumo_id) si no existe
        //    (la migración original no lo tiene)
        Schema::table('recipe_items', function (Blueprint $t) {
            $t->unique(['product_id', 'insumo_id']);
        });
    }

    public function down(): void
    {
        // Revertir unique de recipe_items
        Schema::table('recipe_items', function (Blueprint $t) {
            $t->dropUnique(['product_id', 'insumo_id']);
        });

        // Revertir unit_cost de order_items
        if (Schema::hasColumn('order_items', 'unit_cost')) {
            Schema::table('order_items', function (Blueprint $t) {
                $t->dropColumn('unit_cost');
            });
        }
    }
};
