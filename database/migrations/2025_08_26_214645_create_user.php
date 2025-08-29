<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// 🔹 Migración anónima para crear la tabla "users"
return new class extends Migration
{
    /**
     * Run the migrations.
     * Este método se ejecuta cuando corres "php artisan migrate"
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                          // Clave primaria autoincremental
            $table->string('name');                // Nombre del usuario
            $table->string('email')->unique();     // Correo electrónico único
            $table->string('password');            // Contraseña (encriptada con bcrypt o hash)
            $table->rememberToken();               // Token para sesiones "recordar usuario"
            $table->timestamps();                  // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     * Este método se ejecuta cuando corres "php artisan migrate:rollback"
     */
    public function down(): void
    {
        Schema::dropIfExists('users'); // Elimina la tabla si existe
    }
};
