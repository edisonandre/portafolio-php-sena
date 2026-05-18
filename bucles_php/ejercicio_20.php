<?php
// 20. Crear un menú interactivo que se repita hasta que el usuario elija salir.

$opcion = "";

while ($opcion !== "3") {
    echo "\n--- MENÚ INTERACTIVO --- \n";
    echo "1. Saludar\n";
    echo "2. Ver fecha y hora\n";
    echo "3. Salir\n";
    echo "Elija una opción: ";
    
    $opcion = readline();
    
    switch ($opcion) {
        case "1":
            echo "¡Hola! Esperamos que tengas un gran día.\n";
            break;
        case "2":
            echo "La fecha y hora actual es: " . date("Y-m-d H:i:s") . "\n";
            break;
        case "3":
            echo "Saliendo del programa...\n";
            break;
        default:
            echo "Opción no válida, intente de nuevo.\n";
            break;
    }
}
?>
