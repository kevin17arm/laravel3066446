@extends('layout')
@section('content')
<h2>Bonus: Números entre -225 y 450</h2>
<p>Números generados: {{ implode(', ', $numeros) }}</p>
<ul>
<li>Mayores que 0: {{ $mayores }}</li>
<li>Menores que 0: {{ $menores }}</li>
<li>Iguales a 0: {{ $ceros }}</li>
</ul>
@endsection
