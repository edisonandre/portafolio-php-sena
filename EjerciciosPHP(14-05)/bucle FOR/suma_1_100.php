<?php
echo "==================================================\n";
echo "             SUMAR NÚMEROS DEL 1 AL 100           \n";
echo "==================================================\n";

$suma = 0;

// Bucle para sumar de forma acumulativa del 1 al 100
for ($i = 1; $i <= 100; $i++) {
    $suma += $i;
}

echo "La suma de todos los números del 1 al 100 es: " . $suma . "\n";
echo "==================================================\n";
?>
