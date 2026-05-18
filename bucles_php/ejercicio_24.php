<?php
// 24. Calcular el promedio de un arreglo de números.

$notas = [4.5, 3.8, 5.0, 2.5, 4.2];

if (count($notas) > 0) {
    $suma = array_sum($notas);
    $promedio = $suma / count($notas);
    echo "Notas: " . implode(", ", $notas) . "\n";
    printf("El promedio de las notas es: %.2f\n", $promedio);
} else {
    echo "La lista está vacía.\n";
}
?>
