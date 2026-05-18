<?php
echo "==================================================\n";
echo "          BUSCAR VALOR POR SU CLAVE               \n";
echo "==================================================\n";

$estudiante = [
    "nombre" => "Sofía Medina",
    "curso" => "PHP Avanzado",
    "nota" => 4.8,
    "estado" => "Aprobado"
];

echo "Claves disponibles en el registro: nombre, curso, nota, estado\n\n";
echo "Ingrese la clave que desea buscar: ";
$clave_buscada = trim(readline());

// Pasar a minúsculas para coincidencia exacta
$clave_buscada_min = strtolower($clave_buscada);

// Verificar existencia de la clave
if (array_key_exists($clave_buscada_min, $estudiante)) {
    echo "¡Encontrado! El valor para la clave '" . $clave_buscada_min . "' es: " . $estudiante[$clave_buscada_min] . "\n";
} else {
    echo "La clave '" . $clave_buscada . "' no existe en este registro.\n";
}
echo "==================================================\n";
?>
