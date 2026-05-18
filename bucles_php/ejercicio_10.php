<?php
// 10. Validar una contraseña fija y limitar el acceso si es incorrecta.

$PASSWORD_SISTEMA = "secreto123";

echo "Ingrese su contraseña para acceder: ";
$password_usuario = readline();

if ($password_usuario === $PASSWORD_SISTEMA) {
    echo "Acceso concedido. Bienvenido al sistema.\n";
} else {
    echo "Acceso denegado. Contraseña incorrecta.\n";
}
?>
