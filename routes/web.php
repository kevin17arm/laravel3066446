<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\EjerciciosController;

Route::get('suma/{num1}/{num2}',[OperacionesController:: class ,'sumar']); 
//Primer ejemplo de como usar Laravel , conecta con views en frm_cuadratica.blade.php
//Usar /frmcuadratica en la pagina
Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica'])->name('cuadratica.formulario');
Route::post('frmcuadratica', [OperacionesController::class, 'cuadratica'])->name('cuadratica.calcular');

// Ruta del menú principal
Route::get('/', [EjerciciosController::class, 'menu'])->name('menu');

// Rutas para cada ejercicio
Route::get('/ejercicio1', [EjerciciosController::class, 'ejercicio1'])->name('ejercicio1');
Route::post('/ejercicio1', [EjerciciosController::class, 'ejercicio1']);

Route::get('/ejercicio2', [EjerciciosController::class, 'ejercicio2'])->name('ejercicio2');
Route::post('/ejercicio2', [EjerciciosController::class, 'ejercicio2']);

Route::get('/ejercicio3', [EjerciciosController::class, 'ejercicio3'])->name('ejercicio3');
Route::post('/ejercicio3', [EjerciciosController::class, 'ejercicio3']);

Route::get('/ejercicio4', [EjerciciosController::class, 'ejercicio4'])->name('ejercicio4');
Route::post('/ejercicio4', [EjerciciosController::class, 'ejercicio4']);

Route::get('/ejercicio5', [EjerciciosController::class, 'ejercicio5'])->name('ejercicio5');
Route::post('/ejercicio5', [EjerciciosController::class, 'ejercicio5']);

Route::get('/bonus', [EjerciciosController::class, 'bonus'])->name('bonus');
Route::post('/bonus', [EjerciciosController::class, 'bonus']);

