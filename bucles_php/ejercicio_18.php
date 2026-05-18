<?php
// 18. Sumar números ingresados hasta que la suma total supere 100.

$suma_total = 0;
echo "Ingrese números para sumar. El programa se detendrá cuando la suma sea mayor a 100.\n";

while ($suma_total <= 100) {
    echo "Suma actual: $suma_total. Ingrese un número: ";
    $numero = (float)readline();
    $suma_total += $numero;
}

echo "¡Hecho! La suma final es $suma_total, que es mayor a 100.\n";
?>
