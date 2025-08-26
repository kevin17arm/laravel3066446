@extends('layout')
@section('content')
<h2>Ejercicio 4: Tabla de Multiplicar</h2>
<form method="POST">
@csrf
<input type="number" name="numero" placeholder="Número (1-10)" required>
<button type="submit">Mostrar</button>
</form>
@if(!empty($tabla))
<ul>
@foreach($tabla as $linea)
<li>{{ $linea }}</li>
@endforeach
</ul>
@endif
@endsection
