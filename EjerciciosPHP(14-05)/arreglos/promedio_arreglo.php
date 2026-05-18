<?php
echo "==================================================\n";
echo "         PROMEDIO DE UN ARREGLO DE NÚMEROS        \n";
echo "==================================================\n";

// Definir arreglo de notas/números de prueba
$numeros = [8.5, 9.0, 7.5, 10.0, 6.0];

echo "Números en el arreglo: " . implode(", ", $numeros) . "\n";

$suma = 0;
// Sumar todos los números del arreglo
foreach ($numeros as $num) {
    $suma += $num;
}

// Calcular promedio dividiendo la suma por la cantidad
$promedio = $suma / count($numeros);

echo "--------------------------------------------------\n";
echo "Suma total: " . $suma . "\n";
echo "Cantidad de elementos: " . count($numeros) . "\n";
echo "Promedio calculado: " . round($promedio, 2) . "\n";
echo "==================================================\n";
?>
