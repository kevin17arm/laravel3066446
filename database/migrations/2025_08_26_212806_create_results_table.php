<?php

// 🔹 Importa las clases necesarias para definir la migración
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// 🔹 Se define la migración anónima
return new class extends Migration
{
    // 🔹 Método que se ejecuta cuando corres "php artisan migrate"
    public function up(): void
    {
        // Crear la tabla "results"
        Schema::create('results', function (Blueprint $table) {
            $table->id();          // Columna ID autoincremental (clave primaria)
            $table->float('a');    // Coeficiente "a" de la ecuación cuadrática
            $table->float('b');    // Coeficiente "b"
            $table->float('c');    // Coeficiente "c"
            $table->float('x1');   // Resultado de la primera raíz
            $table->float('x2');   // Resultado de la segunda raíz
            $table->timestamps();  // Campos automáticos: created_at y updated_at
        });
    }

    // 🔹 Método que se ejecuta cuando corres "php artisan migrate:rollback"
    public function down(): void
    {
        // Elimina la tabla "results" si existe
        Schema::dropIfExists('results');
    }
};
