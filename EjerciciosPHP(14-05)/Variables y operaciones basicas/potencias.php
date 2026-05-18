<?php


echo "==================================================\n";
echo "       CÁLCULO DE CUADRADO Y CUBO (POTENCIAS)     \n";
echo "==================================================\n";

// Solicitar el número
echo "Ingrese un número: ";
$num1 = readline();

// Calcular potencias usando el operador exponencial **
$cuadrado = $num1 ** 2;
$cubo = $num1 ** 3;

// Mostrar resultados
echo "\n==================================================\n";
echo "                   RESULTADOS                     \n";
echo "--------------------------------------------------\n";
echo "  Número ingresado: $num1\n";
echo "--------------------------------------------------\n";
echo "  Elevado al cuadrado (num²): " . $cuadrado . "\n";
echo "  Elevado al cubo (num³)    : " . $cubo . "\n";
echo "==================================================\n";
?>
