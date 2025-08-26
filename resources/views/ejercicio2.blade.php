@extends('layout')
@section('content')
<h2>Ejercicio 2: Factorial</h2>
<form method="POST">
@csrf
<input type="number" name="numero" placeholder="Número (1-10)" required>
<button type="submit">Calcular</button>
</form>
@if(isset($resultado))
<p>{{ $resultado }}</p>
@endif
@endsection
