<?php
echo "==================================================\n";
echo "           COMPARAR DOS NÚMEROS (EL MAYOR)        \n";
echo "==================================================\n";

// Solicitar los dos números
echo "Ingrese el primer número: ";
$num1 = (float) readline();

echo "Ingrese el segundo número: ";
$num2 = (float) readline();

// Comparar y mostrar el mayor
if ($num1 > $num2) {
    echo "El número mayor es: " . $num1 . "\n";
} elseif ($num2 > $num1) {
    echo "El número mayor es: " . $num2 . "\n";
} else {
    echo "Ambos números son iguales (" . $num1 . ").\n";
}
echo "==================================================\n";
?>
