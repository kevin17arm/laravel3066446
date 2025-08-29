<?php

use Illuminate\Support\Facades\Route;  
use App\Http\Controllers\OperacionesController;  
use App\Http\Controllers\EjerciciosController;  

// 🔹 Ejemplo básico: ruta que recibe 2 números por la URL y ejecuta el método "sumar" del controlador OperacionesController
// Ejemplo: /suma/5/3  → devuelve la suma de 5 + 3
Route::get('suma/{num1}/{num2}', [OperacionesController::class ,'sumar']); 

// 🔹 Rutas para el formulario de la ecuación cuadrática
// GET: Muestra el formulario (frm_cuadratica.blade.php)
// POST: Procesa los datos enviados del formulario y calcula la solución
Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica'])->name('cuadratica.formulario');
Route::post('frmcuadratica', [OperacionesController::class, 'cuadratica'])->name('cuadratica.calcular');

// 🔹 Ruta del menú principal
// Cuando entras a "/" en el navegador, carga el menú principal con enlaces a todos los ejercicios
Route::get('/', [EjerciciosController::class, 'menu'])->name('menu');

// -------------------- EJERCICIOS --------------------

// 🔹 Ejercicio 1: Juego de adivinar número
// GET: Muestra el formulario
// POST: Procesa el número ingresado y valida si es correcto
Route::get('/ejercicio1', [EjerciciosController::class, 'ejercicio1'])->name('ejercicio1');
Route::post('/ejercicio1', [EjerciciosController::class, 'ejercicio1']);

// 🔹 Ejercicio 2: Calcular factorial de un número
Route::get('/ejercicio2', [EjerciciosController::class, 'ejercicio2'])->name('ejercicio2');
Route::post('/ejercicio2', [EjerciciosController::class, 'ejercicio2']);

// 🔹 Ejercicio 3: Promedio de notas
Route::get('/ejercicio3', [EjerciciosController::class, 'ejercicio3'])->name('ejercicio3');
Route::post('/ejercicio3', [EjerciciosController::class, 'ejercicio3']);

// 🔹 Ejercicio 4: Tabla de multiplicar
Route::get('/ejercicio4', [EjerciciosController::class, 'ejercicio4'])->name('ejercicio4');
Route::post('/ejercicio4', [EjerciciosController::class, 'ejercicio4']);

// 🔹 Ejercicio 5: Análisis de números aleatorios
Route::get('/ejercicio5', [EjerciciosController::class, 'ejercicio5'])->name('ejercicio5');
Route::post('/ejercicio5', [EjerciciosController::class, 'ejercicio5']);

// 🔹 Bonus: Contar positivos, negativos y ceros
Route::get('/bonus', [EjerciciosController::class, 'bonus'])->name('bonus');
Route::post('/bonus', [EjerciciosController::class, 'bonus']);
