<?php
echo "==================================================\n";
echo "            AGENDA TELEFÓNICA                     \n";
echo "==================================================\n";

// Definir diccionario nombre -> teléfono
$agenda = [
    "Juan" => "312-456-7890",
    "María" => "320-123-4567",
    "Pedro" => "315-987-6543",
    "Ana" => "300-555-8888"
];

echo "Contactos registrados en la agenda:\n";
foreach ($agenda as $nombre => $telefono) {
    echo "- " . $nombre . ": " . $telefono . "\n";
}

echo "\nIngrese el nombre del contacto para buscar su teléfono: ";
$contacto = trim(readline());

// Buscar coincidencia insensible a mayúsculas
$encontrado = false;
foreach ($agenda as $nombre => $telefono) {
    if (strcasecmp($nombre, $contacto) === 0) {
        echo "¡Encontrado! El teléfono de " . $nombre . " es: " . $telefono . "\n";
        $encontrado = true;
        break;
    }
}

if (!$encontrado) {
    echo "El contacto '" . $contacto . "' no está registrado en la agenda.\n";
}
echo "==================================================\n";
?>
