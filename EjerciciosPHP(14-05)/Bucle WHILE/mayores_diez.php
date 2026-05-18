<?php
echo "==================================================\n";
echo "    CONTAR NÚMEROS MAYORES A 10 (CON WHILE)       \n";
echo "==================================================\n";

// Solicitar la cantidad total de números a evaluar
echo "¿Cuántos números desea ingresar?: ";
$cantidad = (int) readline();

$contador_mayores = 0;
$i = 1; // Inicializar contador de control

// Bucle WHILE para solicitar cada número uno por uno
while ($i <= $cantidad) {
    echo "Ingrese el número " . $i . ": ";
    $num = (float) readline();
    
    // Condición: Verificar si el número es estrictamente mayor a 10
    if ($num > 10) {
        $contador_mayores++;
    }
    
    $i++; // Incrementar contador de control para evitar bucle infinito
}

echo "--------------------------------------------------\n";
echo "Total de números mayores a 10 ingresados: " . $contador_mayores . "\n";
echo "==================================================\n";
?>
