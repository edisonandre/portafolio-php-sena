<?php

echo "operaciones basicas";

echo "ingrese un numero ";
$num1 = (int) readline();
echo "ingrese otro numero ";
$num2 = (int) readline();

$resul_suma = $num1 + $num2;
$resul_resta = $num1 - $num2;
$resul_multiplicacion = $num1 * $num2;
$resul_division = $num1 / $num2;

echo "la suma de " ." ".$num1." + ".$num2." ". " es = ".$resul_suma . "\n";
echo "la resta de " ." ".$num1." - ".$num2." ". " es = ".$resul_resta . "\n";
echo "la multiplicacion de " ." X ".$num1." ".$num2." ". " es = ".$resul_multiplicacion . "\n";
echo "la division de " ." ".$num1." / ".$num2." ". " es = ".$resul_division . "\n";

?>