<?php
echo "==================================================\n";
echo "        CALCULAR DESCUENTO POR MONTO             \n";
echo "==================================================\n";

// Solicitar monto
echo "Ingrese el monto de la compra: ";
$monto = (float) readline();

// Calcular descuento y total
if ($monto > 100) {
    $descuento = $monto * 0.10;
    $total = $monto - $descuento;
    echo "¡Aplica un descuento del 10%! (-$" . $descuento . ")\n";
    echo "El total a pagar es: $" . $total . "\n";
} else {
    echo "No aplica descuento (compras mayores a $100 reciben 10%).\n";
    echo "El total a pagar es: $" . $monto . "\n";
}
echo "==================================================\n";
?>
