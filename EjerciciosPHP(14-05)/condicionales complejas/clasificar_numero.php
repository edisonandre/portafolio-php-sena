<?php
echo "==================================================\n";
echo "        CLASIFICAR NÚMERO (POS/NEG/CERO)          \n";
echo "==================================================\n";

// Solicitar número
echo "Ingrese un número: ";
$num = (float) readline();

// Clasificar número
if ($num > 0) {
    echo "El número " . $num . " es POSITIVO.\n";
} elseif ($num < 0) {
    echo "El número " . $num . " es NEGATIVO.\n";
} else {
    echo "El número ingresado es CERO.\n";
}
echo "==================================================\n";
?>
