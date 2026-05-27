<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canteens', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 100);
            $table->string('description', 255)->nullable();
            $table->boolean('is_open')->default(true);
            $table->boolean('is_active')->default(true);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedInteger('canteen_id')->nullable();
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->unsignedInteger('canteen_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('canteen_id');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('canteen_id');
        });

        Schema::dropIfExists('canteens');
    }
};
