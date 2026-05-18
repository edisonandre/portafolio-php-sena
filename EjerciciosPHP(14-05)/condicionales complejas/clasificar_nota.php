<?php
echo "==================================================\n";
echo "          CLASIFICACIÓN DE CALIFICACIÓN           \n";
echo "==================================================\n";

// Solicitar la nota
echo "Ingrese la nota (escala de 0.0 a 5.0): ";
$nota = (float) readline();

// Validar y clasificar nota
if ($nota < 0 || $nota > 5) {
    echo "Error: La nota debe estar en el rango de 0.0 a 5.0.\n";
} else {
    if ($nota >= 4.6) {
        echo "Rango Cualitativo: EXCELENTE\n";
    } elseif ($nota >= 4.0) {
        echo "Rango Cualitativo: BUENO\n";
    } elseif ($nota >= 3.5) {
        echo "Rango Cualitativo: REGULAR\n";
    } else {
        echo "Rango Cualitativo: MALO\n";
    }
}
echo "==================================================\n";
?>
