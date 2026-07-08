<?php

function calcularFormula($x, $y)
{
    
    if (($x + $y) == 0)
    {
        return "Não é possível realizar a divisão.";
    }

    
    $resultado = (($x ** 2) + ($y ** 2)) / ($x + $y);

    
    return $resultado;
}



$resultadoFinal = calcularFormula(5, 3);



echo "Resultado da fórmula: " . $resultadoFinal;

?>