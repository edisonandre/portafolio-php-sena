<?php
// 25. Ordenar un arreglo de números de menor a mayor y mostrar el resultado.

$numeros = [45, 12, 89, 3, 27, 56, 1];

echo "Lista original: " . implode(", ", $numeros) . "\n";

// Ordenar la lista
sort($numeros);

echo "Lista ordenada de menor a mayor: " . implode(", ", $numeros) . "\n";
?>
