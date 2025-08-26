@extends('layout')
@section('content')
<h2>Menú Principal</h2>
<a href="{{ route('ejercicio1') }}">Ejercicio 1</a>
<a href="{{ route('ejercicio2') }}">Ejercicio 2</a>
<a href="{{ route('ejercicio3') }}">Ejercicio 3</a>
<a href="{{ route('ejercicio4') }}">Ejercicio 4</a>
<a href="{{ route('ejercicio5') }}">Ejercicio 5</a>
<a href="{{ route('bonus') }}">Bonus</a>
@endsection
