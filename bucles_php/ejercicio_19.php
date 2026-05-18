<?php
// 19. Validar una contraseña y permitir intentos hasta que sea correcta.

$CONTRASENA_CORRECTA = "php123";
$intento = "";

echo "Sistema de seguridad.\n";
while ($intento !== $CONTRASENA_CORRECTA) {
    echo "Ingrese la contraseña: ";
    $intento = readline();
    if ($intento !== $CONTRASENA_CORRECTA) {
        echo "Contraseña incorrecta. Intente de nuevo.\n";
    }
}

echo "¡Acceso concedido!\n";
?>
