<?php
echo "==================================================\n";
echo "      CONVERSOR DE TEMPERATURA (°C a °F)          \n";
echo "==================================================\n";

// Solicitar los grados Celsius
echo "Ingrese la temperatura en grados Celsius (°C): ";
$tempe = readline();

// Convertir a float
$celsius = (float)$tempe;

// Realizar la conversión
// Fórmula: (Celsius * 9/5) + 32
$fahrenheit = ($celsius * 9 / 5) + 32;

echo "\n==================================================\n";
echo "                   RESULTADO                      \n";
echo "--------------------------------------------------\n";
echo "  Temperatura en Celsius    : $celsius °C\n";
echo "  Temperatura en Fahrenheit : " . $fahrenheit . " °F\n";
echo "==================================================\n";
?>
