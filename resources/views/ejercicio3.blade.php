@extends('layout')
@section('content')
<h2>Ejercicio 3: Promedio de Notas</h2>
<form method="POST">
@csrf
@for($i=1;$i<=5;$i++)
<input type="number" name="notas[]" step="0.1" placeholder="Nota {{ $i }}" required>
@endfor
<button type="submit">Calcular</button>
</form>
@if(isset($mensaje))
<p>{{ $mensaje }}</p>
@endif
@endsection
