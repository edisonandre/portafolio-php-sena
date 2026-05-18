<?php
echo "==================================================\n";
echo "          CREAR Y MOSTRAR ARREGLO                 \n";
echo "==================================================\n";

// Crear un arreglo de 5 nombres
$nombres = ["Juan", "María", "Pedro", "Ana", "Luis"];

echo "Los nombres en el arreglo son:\n";
for ($i = 0; $i < count($nombres); $i++) {
    echo "Índice " . $i . ": " . $nombres[$i] . "\n";
}
echo "==================================================\n";
?>
