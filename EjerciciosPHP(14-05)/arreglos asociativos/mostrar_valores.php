<?php
echo "==================================================\n";
echo "    MOSTRAR VALORES DE UN ARREGLO ASOCIATIVO     \n";
echo "==================================================\n";

$producto = [
    "codigo" => "P1002",
    "nombre" => "Teclado Mecánico",
    "precio" => 45.99,
    "stock" => 12
];

// Obtener únicamente los valores usando array_values()
$valores = array_values($producto);

echo "Los valores (values) registrados son:\n";
foreach ($valores as $valor) {
    echo "- " . $valor . "\n";
}
echo "==================================================\n";
?>
