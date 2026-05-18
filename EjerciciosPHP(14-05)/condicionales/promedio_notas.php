<?php
echo "==================================================\n";
echo "         CÁLCULO DE PROMEDIO DE 3 NOTAS           \n";
echo "==================================================\n";

// Solicitar las 3 notas
echo "Ingrese la nota 1: ";
$nota1 = (float) readline();

echo "Ingrese la nota 2: ";
$nota2 = (float) readline();

echo "Ingrese la nota 3: ";
$nota3 = (float) readline();

// Calcular promedio
$promedio = ($nota1 + $nota2 + $nota3) / 3;

// Redondear el promedio a dos posiciones decimales
$promedio_redondeado = round($promedio, 2);

echo "--------------------------------------------------\n";
echo "Promedio obtenido: " . $promedio_redondeado . "\n";

// Verificar aprobación (mínimo 3.0)
if ($promedio_redondeado >= 3.0) {
    echo "Estado: APROBADO\n";
} else {
    echo "Estado: REPROBADO\n";
}
echo "==================================================\n";
?>
