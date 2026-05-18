<?php
// 9. Calcular el promedio de 3 notas y mostrar si el estudiante aprueba, recupera o reprueba.

echo "Ingrese la nota 1: ";
$nota1 = (float)readline();
echo "Ingrese la nota 2: ";
$nota2 = (float)readline();
echo "Ingrese la nota 3: ";
$nota3 = (float)readline();

$promedio = ($nota1 + $nota2 + $nota3) / 3;
printf("Su promedio es: %.2f\n", $promedio);

if ($promedio >= 3.0) {
    echo "Resultado: APRUEBA\n";
} elseif ($promedio >= 2.0) {
    echo "Resultado: RECUPERA\n";
} else {
    echo "Resultado: REPRUEBA\n";
}
?>
