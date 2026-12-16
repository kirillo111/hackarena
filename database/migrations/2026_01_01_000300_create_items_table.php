<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Основний об'єкт — подія (CTF, воркшоп, тренінг, лекція).
 * Назва таблиці items збігається з методичкою.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            // Категорію з подіями видалити не можна
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            // Автор (адміністратор, що створив подію)
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('title', 150);
            $table->text('description');
            $table->string('type', 20);
            $table->string('level', 20);
            $table->string('format', 20);
            $table->string('location', 150)->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('capacity');
            $table->string('status', 20)->default('draft');
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->index(['status', 'starts_at']);
            $table->index('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
