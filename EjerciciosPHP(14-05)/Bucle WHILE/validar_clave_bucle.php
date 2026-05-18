<?php
echo "==================================================\n";
echo "      VALIDAR CONTRASEÑA HASTA QUE SEA CORRECTA    \n";
echo "==================================================\n";

$contrasena_correcta = "secreto123";
$contrasena_ingresada = "";

// Bucle while que insiste hasta que la clave ingresada coincida con la correcta
while ($contrasena_ingresada !== $contrasena_correcta) {
    echo "Ingrese la contraseña: ";
    $contrasena_ingresada = trim(readline());
    
    if ($contrasena_ingresada !== $contrasena_correcta) {
        echo "Contraseña incorrecta. Intente de nuevo.\n\n";
    }
}

echo "¡Contraseña correcta! Acceso concedido.\n";
echo "==================================================\n";
?>
