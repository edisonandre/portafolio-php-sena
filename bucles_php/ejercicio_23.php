<?php
// 23. Buscar un elemento dentro de un arreglo y mostrar si existe o no.

$frutas = ["manzana", "pera", "uva", "naranja", "mango"];
echo "¿Qué fruta desea buscar? ";
$busqueda = strtolower(trim(readline()));

if (in_array($busqueda, $frutas)) {
    echo "¡Sí! La fruta '$busqueda' se encuentra en la lista.\n";
} else {
    echo "Lo siento, '$busqueda' no está en la lista.\n";
}
?>
