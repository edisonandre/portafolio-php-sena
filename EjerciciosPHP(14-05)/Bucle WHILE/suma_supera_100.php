<?php
echo "==================================================\n";
echo "       SUMAR NÚMEROS HASTA SUPERAR 100            \n";
echo "==================================================\n";

$suma = 0;

// Bucle while hasta que el acumulador sea mayor a 100
while ($suma <= 100) {
    echo "Suma actual: " . $suma . "\n";
    echo "Ingrese un número para sumar: ";
    $num = (float) readline();
    $suma += $num;
}

echo "--------------------------------------------------\n";
echo "¡Bucle finalizado! La suma total superó 100.\n";
echo "Suma final total: " . $suma . "\n";
echo "==================================================\n";
?>
