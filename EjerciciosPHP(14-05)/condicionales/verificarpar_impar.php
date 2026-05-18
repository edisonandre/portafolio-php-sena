<?php
echo "==================================================\n";
echo "             VERIFICAR PAR O IMPAR                \n";
echo "==================================================\n";

// Solicitar número
echo "Ingrese un número: ";
$num = (int) readline();

// Determinar si es par o impar
if ($num % 2 == 0) {
    echo "El número " . $num . " es PAR.\n";
} else {
    echo "El número " . $num . " es IMPAR.\n";
}
echo "==================================================\n";
?>
