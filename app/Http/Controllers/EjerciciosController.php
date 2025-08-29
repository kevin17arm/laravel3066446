<?php  
namespace App\Http\Controllers;  
use Illuminate\Http\Request;  

// Definimos la clase del controlador
class EjerciciosController extends Controller {     

    // 🔹 Muestra el menú principal con los enlaces a cada ejercicio
    public function menu()     
    {         
        return view('menu');     
    }  

    // 🔹 Ejercicio 1: Adivinar un número del 1 al 70
    public function ejercicio1(Request $request)     
    {         
        // Si no existe un número en la sesión, se genera uno aleatorio y se guardan los intentos
        if (!session()->has('numero')) {             
            session(['numero' => rand(1,70), 'intentos' => 0]);         
        }  

        $mensaje = ""; // Mensaje que se mostrará al usuario

        // Si el formulario fue enviado por POST
        if ($request->isMethod('post')) {             
            $numero = session('numero'); // Recupera el número guardado en sesión
            $intentos = session('intentos') + 1; // Incrementa los intentos
            session(['intentos' => $intentos]);  

            $input = $request->input('numero'); // Número ingresado por el usuario  

            // Comparar el número ingresado con el número secreto
            if ($input == $numero) {                 
                $mensaje = "¡Correcto! Adivinaste en $intentos intentos.";  
                // Reinicia el juego eliminando las variables de sesión
                session()->forget(['numero','intentos']);             
            } elseif ($input < $numero) {                 
                $mensaje = "El número es mayor.";             
            } else {                 
                $mensaje = "El número es menor.";             
            }         
        }  

        // Retorna la vista con el mensaje correspondiente
        return view('ejercicio1', compact('mensaje'));     
    }  

    // 🔹 Ejercicio 2: Calcular el factorial de un número entre 1 y 10
    public function ejercicio2(Request $request)     
    {         
        $resultado = null; // Variable para guardar el resultado  

        if ($request->isMethod('post')) {             
            $n = (int)$request->input('numero'); // Número ingresado por el usuario

            // Validar rango del número
            if ($n >= 1 && $n <= 10) {                 
                $factorial = 1;  
                // Calcular factorial con un bucle
                for ($i = 1; $i <= $n; $i++) {                     
                    $factorial *= $i;                 
                }  
                $resultado = "El factorial de $n es: $factorial";             
            } else {                 
                $resultado = "Número fuera de rango (1-10).";             
            }         
        }  

        // Enviar resultado a la vista
        return view('ejercicio2', compact('resultado'));     
    }  

    // 🔹 Ejercicio 3: Calcular promedio de notas
    public function ejercicio3(Request $request)     
    {         
        $mensaje = null;  

        if ($request->isMethod('post')) {             
            $notas = $request->input('notas'); // Recibe array de notas
            $validas = true;  

            // Validar que todas las notas estén entre 0 y 5
            foreach ($notas as $n) {                 
                if ($n < 0 || $n > 5) {                     
                    $validas = false;                     
                    break;                 
                }             
            }  

            if ($validas) {                 
                $promedio = array_sum($notas) / count($notas); // Calcula promedio
                // Mensaje de aprobación o reprobación
                $mensaje = "Promedio: $promedio. " . ($promedio >= 3 ? "Aprobó." : "Reprobó.");             
            } else {                 
                $mensaje = "Notas fuera de rango (0-5).";             
            }         
        }  

        return view('ejercicio3', compact('mensaje'));     
    }  

    // 🔹 Ejercicio 4: Tabla de multiplicar
    public function ejercicio4(Request $request)     
    {         
        $tabla = []; // Aquí se guardarán los resultados  

        if ($request->isMethod('post')) {             
            $n = (int)$request->input('numero');  

            // Validar rango
            if ($n >= 1 && $n <= 10) {                 
                // Generar tabla de multiplicar del número
                for ($i = 1; $i <= 10; $i++) {                     
                    $tabla[] = "$n x $i = " . ($n * $i);                 
                }             
            } else {                 
                $tabla[] = "Número fuera de rango (1-10).";             
            }         
        }  

        return view('ejercicio4', compact('tabla'));     
    }  

    // 🔹 Ejercicio 5: Análisis de 20 números aleatorios
    public function ejercicio5()     
    {         
        $numeros = [];  
        for ($i = 0; $i < 20; $i++) {             
            $numeros[] = rand(1,70);         
        }  

        $imparesMult8 = 0; // Contador de impares múltiplos de 8
        $pares = [];       // Lista de números pares
        $mayorMult7 = null; // Mayor múltiplo de 7
        $contarEspecificos = 0; // Contador de números específicos
        $especificos = [6,11,17]; // Números a buscar  

        // Recorrer números para analizarlos
        foreach ($numeros as $n) {             
            if ($n % 2 != 0 && $n % 8 == 0) $imparesMult8++;  
            if ($n % 2 == 0) $pares[] = $n;  
            if ($n % 7 == 0 && ($mayorMult7 === null || $n > $mayorMult7)) $mayorMult7 = $n;  
            if (in_array($n, $especificos)) $contarEspecificos++;         
        }  

        // Calcular promedio de pares
        $promedioPares = count($pares) > 0 ? array_sum($pares)/count($pares) : 0;  

        return view('ejercicio5', compact('numeros','imparesMult8','promedioPares','mayorMult7','contarEspecificos'));     
    }  

    // 🔹 Ejercicio Bonus: Contar positivos, negativos y ceros
    public function bonus()     
    {         
        $numeros = [];  
        for ($i = 0; $i < 20; $i++) {             
            $numeros[] = rand(-225,450);         
        }  

        $mayores = $menores = $ceros = 0;  

        // Clasificar números
        foreach ($numeros as $n) {             
            if ($n > 0) $mayores++;  
            elseif ($n < 0) $menores++;  
            else $ceros++;         
        }  

        return view('bonus', compact('numeros','mayores','menores','ceros'));     
    } 
}
