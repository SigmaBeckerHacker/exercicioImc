@extends('layouts.main_layout')

@section('content')
    <h1>Seu IMC é: {{ $imc }}</h1>
    @if ($imc < 18.5)
        <p>Classificação: Abaixo do peso</p>
    @elseif ($imc >= 18.5 && $imc < 25) 
        <p>Classificação: Peso normal</p>
    @elseif ($imc >= 25 && $imc < 30)
        <p>Classificação: Sobrepeso</p>
    @elseif ($imc >= 30)
        <p>Classificação: Obesidade</p>
    @endif
@endsection