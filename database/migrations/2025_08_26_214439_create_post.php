<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// 🔹 Migración anónima para crear la tabla "post"
return new class extends Migration
{
    /**
     * Run the migrations.
     * Este método se ejecuta cuando corres "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('post', function (Blueprint $table) {
            $table->id();               // Columna ID autoincremental (clave primaria)
            
            // ⚠️ ERROR en tu código: Laravel no tiene $table->name() ni $table->body()
            // Lo correcto es:
            $table->string('name');     // Columna tipo VARCHAR → nombre del post
            $table->text('body');       // Columna tipo TEXT → contenido del post
            
            $table->timestamps();       // Columna created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     * Este método se ejecuta cuando corres "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('post'); // Elimina la tabla si existe
    }
};
