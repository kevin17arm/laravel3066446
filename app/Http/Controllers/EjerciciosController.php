<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EjerciciosController extends Controller
{
    public function menu()
    {
        return view('menu');
    }

    public function ejercicio1(Request $request)
    {
        // Genera un número aleatorio si no existe en sesión
        if (!session()->has('numero')) {
            session(['numero' => rand(1,70), 'intentos' => 0]);
        }

        $mensaje = "";
        if ($request->isMethod('post')) {
            $numero = session('numero');
            $intentos = session('intentos') + 1;
            session(['intentos' => $intentos]);

            $input = $request->input('numero');

            if ($input == $numero) {
                $mensaje = "¡Correcto! Adivinaste en $intentos intentos.";
                session()->forget(['numero','intentos']);
            } elseif ($input < $numero) {
                $mensaje = "El número es mayor.";
            } else {
                $mensaje = "El número es menor.";
            }
        }

        return view('ejercicio1', compact('mensaje'));
    }

    public function ejercicio2(Request $request)
    {
        $resultado = null;
        if ($request->isMethod('post')) {
            $n = (int)$request->input('numero');
            if ($n >= 1 && $n <= 10) {
                $factorial = 1;
                for ($i = 1; $i <= $n; $i++) {
                    $factorial *= $i;
                }
                $resultado = "El factorial de $n es: $factorial";
            } else {
                $resultado = "Número fuera de rango (1-10).";
            }
        }
        return view('ejercicio2', compact('resultado'));
    }

    public function ejercicio3(Request $request)
    {
        $mensaje = null;
        if ($request->isMethod('post')) {
            $notas = $request->input('notas');
            $validas = true;
            foreach ($notas as $n) {
                if ($n < 0 || $n > 5) {
                    $validas = false;
                    break;
                }
            }
            if ($validas) {
                $promedio = array_sum($notas) / count($notas);
                $mensaje = "Promedio: $promedio. " . ($promedio >= 3 ? "Aprobó." : "Reprobó.");
            } else {
                $mensaje = "Notas fuera de rango (0-5).";
            }
        }
        return view('ejercicio3', compact('mensaje'));
    }

    public function ejercicio4(Request $request)
    {
        $tabla = [];
        if ($request->isMethod('post')) {
            $n = (int)$request->input('numero');
            if ($n >= 1 && $n <= 10) {
                for ($i = 1; $i <= 10; $i++) {
                    $tabla[] = "$n x $i = " . ($n * $i);
                }
            } else {
                $tabla[] = "Número fuera de rango (1-10).";
            }
        }
        return view('ejercicio4', compact('tabla'));
    }

    public function ejercicio5()
    {
        $numeros = [];
        for ($i = 0; $i < 20; $i++) {
            $numeros[] = rand(1,70);
        }

        $imparesMult8 = 0;
        $pares = [];
        $mayorMult7 = null;
        $contarEspecificos = 0;
        $especificos = [6,11,17];

        foreach ($numeros as $n) {
            if ($n % 2 != 0 && $n % 8 == 0) $imparesMult8++;
            if ($n % 2 == 0) $pares[] = $n;
            if ($n % 7 == 0 && ($mayorMult7 === null || $n > $mayorMult7)) $mayorMult7 = $n;
            if (in_array($n, $especificos)) $contarEspecificos++;
        }

        $promedioPares = count($pares) > 0 ? array_sum($pares)/count($pares) : 0;

        return view('ejercicio5', compact('numeros','imparesMult8','promedioPares','mayorMult7','contarEspecificos'));
    }

    public function bonus()
    {
        $numeros = [];
        for ($i = 0; $i < 20; $i++) {
            $numeros[] = rand(-225,450);
        }

        $mayores = $menores = $ceros = 0;
        foreach ($numeros as $n) {
            if ($n > 0) $mayores++;
            elseif ($n < 0) $menores++;
            else $ceros++;
        }

        return view('bonus', compact('numeros','mayores','menores','ceros'));
    }
}
