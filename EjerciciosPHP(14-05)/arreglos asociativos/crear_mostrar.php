<?php
echo "==================================================\n";
echo "       CREAR Y MOSTRAR ARREGLO ASOCIATIVO         \n";
echo "==================================================\n";

// Crear un arreglo asociativo (diccionario) con nombre, edad y otros campos
$persona = [
    "nombre" => "Carlos Gómez",
    "edad" => 25,
    "ciudad" => "Bogotá",
    "profesion" => "Desarrollador"
];

echo "Datos registrados en el diccionario:\n";
// Recorrer llave-valor
foreach ($persona as $clave => $valor) {
    echo ucfirst($clave) . ": " . $valor . "\n";
}
echo "==================================================\n";
?>
