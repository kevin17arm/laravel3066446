@extends('layout')
@section('content')
<h2>Ejercicio 5: Análisis de 20 números</h2>
<p>Números generados: {{ implode(', ', $numeros) }}</p>
<ul>
<li>Impares múltiplos de 8: {{ $imparesMult8 }}</li>
<li>Promedio de pares: {{ $promedioPares }}</li>
<li>Mayor múltiplo de 7: {{ $mayorMult7 }}</li>
<li>Veces que aparecen 6,11,17: {{ $contarEspecificos }}</li>
</ul>
@endsection
