<?php
// 16. Solicitar números al usuario hasta que ingrese el número 0.

while (true) {
    echo "Ingrese un número (0 para salir): ";
    $numero = (int)readline();
    
    if ($numero === 0) {
        echo "Saliendo...\n";
        break;
    }
    echo "Ingresaste el número: $numero\n";
}
?>
