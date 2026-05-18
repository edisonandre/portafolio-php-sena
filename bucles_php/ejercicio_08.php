<?php
// 8. Comparar tres números y mostrar cuál es el mayor y cuál es el menor.

echo "Ingrese el primer número: ";
$n1 = (float)readline();
echo "Ingrese el segundo número: ";
$n2 = (float)readline();
echo "Ingrese el tercer número: ";
$n3 = (float)readline();

$mayor = max($n1, $n2, $n3);
$menor = min($n1, $n2, $n3);

echo "El número mayor es: $mayor\n";
echo "El número menor es: $menor\n";
?>
