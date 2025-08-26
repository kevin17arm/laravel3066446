<?php
namespace App\Http\Controllers;

use App\Models\Result;
use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function frmcuadratica()
    {
        return view('frm_cuadratica');
    }

    public function cuadratica(Request $request)
    {
        $a = (float) $request->a;
        $b = (float) $request->b;
        $c = (float) $request->c;

        $ecu1 = $b * $b - (4 * $a * $c);

        if ($ecu1 > 0 && $a != 0) {
            $raiz = sqrt($ecu1);
            $x1 = (-$b + $raiz) / (2 * $a);
            $x2 = (-$b - $raiz) / (2 * $a);

            $resultado = new Result();
            $resultado->a = $a;
            $resultado->b = $b;
            $resultado->c = $c;
            $resultado->x1 = $x1;
            $resultado->x2 = $x2;
            $resultado->save();

            return redirect()->route('cuadratica.formulario')->with([
                'x1' => number_format($x1, 2),
                'x2' => number_format($x2, 2),
                'a' => $a,
                'b' => $b,
                'c' => $c
            ]);
        } else {
            return redirect()->route('cuadratica.formulario')->with('error', 'Ingrese otros valores...');
        }
    }
}
