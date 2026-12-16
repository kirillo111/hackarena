<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Заявки (реєстрації) користувачів на події.
 * Один користувач — одна заявка на подію: UNIQUE(user_id, item_id).
 * Скасована заявка не видаляється, а отримує статус cancelled.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // RESTRICT: подію із заявками база не дасть видалити — лише архівувати
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('active');
            $table->string('ticket_code', 20)->unique();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'item_id']);
            $table->index(['item_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
