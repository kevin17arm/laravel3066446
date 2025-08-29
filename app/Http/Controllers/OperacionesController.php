<?php
namespace App\Http\Controllers;

use App\Models\Result; // Importa el modelo "Result" para guardar en la base de datos
use Illuminate\Http\Request; // Importa la clase Request para manejar los datos enviados en formularios

class OperacionesController extends Controller
{
    // 🔹 Método para mostrar el formulario de la ecuación cuadrática
    // Se conecta con la vista "frm_cuadratica.blade.php"
    public function frmcuadratica()
    {
        return view('frm_cuadratica');
    }

    // 🔹 Método que recibe los valores enviados del formulario y calcula las raíces
    public function cuadratica(Request $request)
    {
        // Se reciben los coeficientes a, b y c desde el formulario
        $a = (float) $request->a;
        $b = (float) $request->b;
        $c = (float) $request->c;

        // Fórmula discriminante: b² - 4ac
        $ecu1 = $b * $b - (4 * $a * $c);

        // 🔹 Si el discriminante es positivo y "a" no es cero, hay 2 soluciones reales
        if ($ecu1 > 0 && $a != 0) {
            $raiz = sqrt($ecu1); // Se calcula la raíz cuadrada del discriminante

            // Fórmula general para calcular las raíces
            $x1 = (-$b + $raiz) / (2 * $a);
            $x2 = (-$b - $raiz) / (2 * $a);

            // 🔹 Guardamos los resultados en la base de datos usando el modelo "Result"
            $resultado = new Result();
            $resultado->a = $a;
            $resultado->b = $b;
            $resultado->c = $c;
            $resultado->x1 = $x1;
            $resultado->x2 = $x2;
            $resultado->save();

            // 🔹 Redirigimos de vuelta al formulario con los resultados listos para mostrar
            return redirect()->route('cuadratica.formulario')->with([
                'x1' => number_format($x1, 2), // Se envían las soluciones formateadas a 2 decimales
                'x2' => number_format($x2, 2),
                'a' => $a,
                'b' => $b,
                'c' => $c
            ]);
        } else {
            // 🔹 Si no hay soluciones reales o "a" es cero, se envía un mensaje de error
            return redirect()->route('cuadratica.formulario')->with('error', 'Ingrese otros valores...');
        }
    }
}
