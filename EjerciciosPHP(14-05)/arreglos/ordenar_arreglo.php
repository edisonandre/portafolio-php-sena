<?php
echo "==================================================\n";
echo "             ORDENAR ARREGLO                      \n";
echo "==================================================\n";

$numeros = [15, 3, 99, 42, 8, 23, 1];

echo "Arreglo original:\n";
echo "[" . implode(", ", $numeros) . "]\n\n";

// Ordenar de menor a mayor (orden ascendente) usando la función nativa sort()
sort($numeros);

echo "Arreglo ordenado de menor a mayor:\n";
echo "[" . implode(", ", $numeros) . "]\n";
echo "==================================================\n";
?>
