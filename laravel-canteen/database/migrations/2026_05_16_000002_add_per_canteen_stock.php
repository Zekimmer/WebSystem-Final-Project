<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Junction table: each canteen has its own stock per menu item
        Schema::create('canteen_menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('canteen_id');
            $table->unsignedInteger('menu_item_id');
            $table->integer('stock')->default(0);
            $table->unique(['canteen_id', 'menu_item_id']);
        });

        // Track which canteen handles each order
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('canteen_id')->nullable()->after('teacher_id');
        });

        // Remove canteen_id from menu_items (moved to junction table)
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('canteen_id');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->unsignedInteger('canteen_id')->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('canteen_id');
        });
        Schema::dropIfExists('canteen_menu_items');
    }
};
