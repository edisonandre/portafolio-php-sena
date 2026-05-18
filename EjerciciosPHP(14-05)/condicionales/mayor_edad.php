<?php
echo "==================================================\n";
echo "            DETERMINAR MAYORÍA DE EDAD            \n";
echo "==================================================\n";

// Solicitar edad
echo "Ingrese su edad: ";
$edad = (int) readline();

// Verificar si es mayor de edad (18 años o más)
if ($edad >= 18) {
    echo "La persona es MAYOR de edad.\n";
} else {
    echo "La persona es MENOR de edad.\n";
}
echo "==================================================\n";
?>
