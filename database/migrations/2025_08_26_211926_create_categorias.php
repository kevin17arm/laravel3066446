<?php

// Importa las clases necesarias para manejar migraciones y crear tablas
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// 🔹 Definición de la migración anónima
return new class extends Migration
{
    /**
     * Run the migrations.
     * Aquí se define qué pasa cuando ejecutamos "php artisan migrate"
     */
    public function up(): void
    {
        // 🔹 Crea la tabla "categorias" en la base de datos
    Schema::create('categorias', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // campo nombre de la categoría
});

        
    }

    /**
     * Reverse the migrations.
     * Aquí se define qué pasa cuando ejecutamos "php artisan migrate:rollback"
     */
    public function down(): void
    {
        // 🔹 Elimina la tabla "categorias" si existe
        Schema::dropIfExists('categorias');
    }
};
