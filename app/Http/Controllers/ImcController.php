<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImcController extends Controller
{
    public function form(){
        return view('form_view');
    }

    public function calcular (Request $request){
        $peso = $request->peso;
        $altura = $request->altura;
        $imc = round($peso / ($altura * $altura), 2);
        return view('result_view', compact('imc'));


    }
}
