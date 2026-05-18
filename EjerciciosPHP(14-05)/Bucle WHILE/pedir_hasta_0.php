<?php
echo "==================================================\n";
echo "        INGRESAR NÚMEROS HASTA QUE SEA 0          \n";
echo "==================================================\n";

$num = -1; // Inicializar con un valor diferente de cero

// Bucle while hasta que el número ingresado sea cero
while ($num != 0) {
    echo "Ingrese un número (0 para terminar): ";
    $num = (float) readline();
}

echo "Bucle terminado. ¡Ha ingresado el número 0!\n";
echo "==================================================\n";
?>
