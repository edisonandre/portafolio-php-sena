<?php
echo "==================================================\n";
echo "     MOSTRAR CLAVES DE UN ARREGLO ASOCIATIVO      \n";
echo "==================================================\n";

$producto = [
    "codigo" => "P1002",
    "nombre" => "Teclado Mecánico",
    "precio" => 45.99,
    "stock" => 12
];

// Obtener únicamente las llaves usando array_keys()
$claves = array_keys($producto);

echo "Las claves (keys) disponibles son:\n";
foreach ($claves as $clave) {
    echo "- " . $clave . "\n";
}
echo "==================================================\n";
?>
