<?php
echo "==================================================\n";
echo "          RECORRER ARREGLO CON FOREACH            \n";
echo "==================================================\n";

// Crear un arreglo
$frutas = ["Manzana", "Banana", "Naranja", "Fresa", "Uva"];

echo "Listado de frutas:\n";
// Usar bucle foreach para obtener índice y valor
foreach ($frutas as $indice => $fruta) {
    echo "Fruta [" . $indice . "]: " . $fruta . "\n";
}
echo "==================================================\n";
?>
