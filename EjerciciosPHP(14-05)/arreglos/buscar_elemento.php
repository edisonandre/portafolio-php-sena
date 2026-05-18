<?php
echo "==================================================\n";
echo "          BUSCAR ELEMENTO EN ARREGLO              \n";
echo "==================================================\n";

$paises = ["Colombia", "México", "España", "Argentina", "Perú"];

echo "Lista de países de ejemplo: Colombia, México, España, Argentina, Perú\n\n";
echo "Ingrese el nombre del país a buscar: ";
$busqueda = trim(readline());

$encontrado = false;
$posicion = -1;

// Buscar de manera insensible a mayúsculas/minúsculas
foreach ($paises as $indice => $pais) {
    if (strcasecmp($pais, $busqueda) === 0) {
        $encontrado = true;
        $posicion = $indice;
        $nombre_exacto = $pais;
        break;
    }
}

if ($encontrado) {
    echo "¡Encontrado! El país '" . $nombre_exacto . "' está en el índice " . $posicion . ".\n";
} else {
    echo "El país '" . $busqueda . "' no se encuentra en el arreglo.\n";
}
echo "==================================================\n";
?>
