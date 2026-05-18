<?php
echo "==================================================\n";
echo "             VERIFICAR AÑO BISIESTO               \n";
echo "==================================================\n";

// Solicitar año
echo "Ingrese un año: ";
$anio = (int) readline();

// Determinar si es bisiesto
// Un año es bisiesto si es divisible por 4 y no por 100, excepto si es divisible por 400
if (($anio % 4 == 0 && $anio % 100 != 0) || ($anio % 400 == 0)) {
    echo "El año " . $anio . " es BISIESTO.\n";
} else {
    echo "El año " . $anio . " NO es bisiesto.\n";
}
echo "==================================================\n";
?>
