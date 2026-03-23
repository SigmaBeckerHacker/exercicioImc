@extends('layouts.main_layout')

@section('content')
    <h2>Insira suas informações:</h2>
    
        <form method="post" action="/calcular">
            @csrf
            Peso (Aproximado para o inteiro mais próximo):<br>
            <input type="number" name="peso" step="0.01"><br><br>
            Altura em m:<br>
            <input type="number" name="altura" step="0.01"><br><br>
            <button type="submit">Enviar</button>
        </form>
@endsection