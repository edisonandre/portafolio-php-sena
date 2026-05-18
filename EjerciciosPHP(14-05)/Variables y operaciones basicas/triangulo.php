<?php
echo "==================================================\n";
echo "           ÁREA DE UN TRIÁNGULO                   \n";
echo "==================================================\n";

// Solicitar la base del triángulo
echo "Ingrese la base del triángulo: ";
$inputBase = readline();


// Solicitar la altura del triángulo
echo "Ingrese la altura del triángulo: ";
$inputAltura = readline();
// Convertir a float
$base = (float)$inputBase;
$altura = (float)$inputAltura;

$area = ($base * $altura) / 2;

// Mostrar el resultado de manera elegante
echo "\n==================================================\n";
echo "                   RESULTADO                      \n";
echo "--------------------------------------------------\n";
echo "  Base   : $base\n";
echo "  Altura : $altura\n";
echo "  Fórmula: (Base × Altura) / 2\n";
echo "  Área   : " . $area . " unidades cuadradas\n";
echo "==================================================\n";
?>
