<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loginusers', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Username', 100)->unique();
            $table->string('PasswordHash', 255);
            $table->string('Role', 50);
            $table->boolean('IsActive')->default(true);
            $table->boolean('MustChangePassword')->default(true);
            $table->dateTime('CreatedAt')->useCurrent();
        });

        Schema::create('activitylogs', function (Blueprint $table) {
            $table->increments('Id');
            $table->dateTime('OccurredAt');
            $table->text('ActorUsername');
            $table->text('ActorRole');
            $table->text('Action');
            $table->text('EntityType');
            $table->text('EntityKey');
            $table->text('Details')->nullable();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->increments('id');
            $table->string('student_id', 20)->unique();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->tinyInteger('grade_level')->nullable();
            $table->string('section', 50)->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('teacher_id', 20)->unique();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('password_hash', 255)->default('');
            $table->string('department', 50)->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->increments('id');
            $table->string('employee_id', 20)->unique();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('password_hash', 255)->default('');
            $table->string('position', 50)->nullable();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('daily_menu', function (Blueprint $table) {
            $table->increments('id');
            $table->date('date');
            $table->string('description', 255)->nullable();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 100);
            $table->decimal('price', 6, 2);
            $table->string('category', 50)->nullable();
            $table->integer('stock')->default(100);
            $table->string('image_url', 255)->nullable();
        });

        Schema::create('menu_schedule', function (Blueprint $table) {
            $table->increments('id');
            $table->tinyInteger('day_of_week')->nullable();
            $table->unsignedInteger('menu_item_id');
            $table->unsignedInteger('daily_menu_id')->nullable();
            $table->foreign('menu_item_id')->references('id')->on('menu_items');
            $table->foreign('daily_menu_id')->references('id')->on('daily_menu')->nullOnDelete();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('student_id')->nullable();
            $table->unsignedInteger('teacher_id')->nullable();
            $table->string('status', 20)->default('draft');
            $table->string('preferred_time', 20)->nullable();
            $table->dateTime('created_at')->nullable()->useCurrent();
            $table->dateTime('pickup_time')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->foreign('student_id')->references('id')->on('students')->nullOnDelete();
            $table->foreign('teacher_id')->references('id')->on('teachers')->nullOnDelete();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('item_id');
            $table->tinyInteger('quantity')->default(1);
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreign('item_id')->references('id')->on('menu_items');
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('order_id');
            $table->decimal('amount', 8, 2);
            $table->dateTime('transaction_date')->nullable()->useCurrent();
            $table->string('payment_status', 20)->default('pending');
            $table->unsignedInteger('processed_by');
            $table->foreign('order_id')->references('id')->on('orders');
            $table->foreign('processed_by')->references('id')->on('employees');
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::unprepared('DROP VIEW IF EXISTS orders_with_customers');
            DB::unprepared("CREATE VIEW orders_with_customers AS SELECT o.id, CASE WHEN o.student_id IS NOT NULL THEN CONCAT(s.first_name, ' ', s.last_name) WHEN o.teacher_id IS NOT NULL THEN CONCAT(t.first_name, ' ', t.last_name) ELSE 'Walk-in' END AS customer_name, CASE WHEN o.student_id IS NOT NULL THEN 'Student' WHEN o.teacher_id IS NOT NULL THEN 'Teacher' ELSE 'Walk-in' END AS customer_type, o.status, o.preferred_time, o.created_at, o.pickup_time FROM orders o LEFT JOIN students s ON s.id = o.student_id LEFT JOIN teachers t ON t.id = o.teacher_id");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::unprepared('DROP VIEW IF EXISTS orders_with_customers');
        }

        Schema::dropIfExists('transactions');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('menu_schedule');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('daily_menu');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('students');
        Schema::dropIfExists('activitylogs');
        Schema::dropIfExists('loginusers');
    }
};
