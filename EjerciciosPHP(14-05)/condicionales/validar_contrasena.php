<?php
echo "==================================================\n";
echo "              VALIDAR CONTRASEÑA                  \n";
echo "==================================================\n";

// Definir la contraseña correcta fija
$contrasena_correcta = "secreto123";

// Solicitar contraseña
echo "Ingrese la contraseña: ";
$contrasena_ingresada = trim(readline());

// Validar contraseña
if ($contrasena_ingresada === $contrasena_correcta) {
    echo "Acceso concedido. La contraseña es CORRECTA.\n";
} else {
    echo "Acceso denegado. La contraseña es INCORRECTA.\n";
}
echo "==================================================\n";
?>
