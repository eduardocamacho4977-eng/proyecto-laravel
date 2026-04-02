<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function sumar($num1, $num2)
    {
        $resultado = $num1 + $num2;
        return $resultado;
    }

    public function restar($num1, $num2)
    {
        $resultado = $num1 - $num2;
        return $resultado;
    }

    public function multiplicar($num1, $num2)
    {
        $resultado = $num1 * $num2;
        return $resultado;
    }

    public function dividir($num1, $num2)
    {
        if($num2 == 0){
            return "No se puede dividir entre cero";
        }

        $resultado = $num1 / $num2;
        return $resultado;
    }
   public function ecuacionCuadratica($a, $b, $c)
{
    $discriminante = ($b*$b) - (4*$a*$c);

    $x1 = (-$b + sqrt($discriminante)) / (2*$a);
    $x2 = (-$b - sqrt($discriminante)) / (2*$a);

    return "La solución 1 es: " . $x1 . " y la solución 2 es: " . $x2;
}
}