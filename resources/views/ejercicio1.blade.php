@extends('layout')
@section('content')
<h2>Ejercicio 1: Adivina el número</h2>
<form method="POST">
@csrf
<input type="number" name="numero" placeholder="Escribe tu número" required>
<button type="submit">Probar</button>
</form>
@if(isset($mensaje))
<p>{{ $mensaje }}</p>
@endif
@endsection
