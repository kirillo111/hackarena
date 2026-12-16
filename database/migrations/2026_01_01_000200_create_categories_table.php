<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Категорії (напрями кібербезпеки): Web Security, OSINT, … */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 100)->unique();
            // Короткий код для обкладинок і міток: WEB, OSN, DFR…
            $table->string('code', 6)->unique();
            $table->string('description', 500)->nullable();
            // Колір напряму у форматі #RRGGBB
            $table->string('color', 7)->default('#d4ff3a');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
