<?php
echo "==================================================\n";
echo "                INICIO DE SESIÓN                  \n";
echo "==================================================\n";

// Definir credenciales fijas
$usuario_correcto = "admin";
$contrasena_correcta = "12345";

// Solicitar usuario y contraseña
echo "Ingrese el usuario: ";
$usuario_ingresado = trim(readline());

echo "Ingrese la contraseña: ";
$contrasena_ingresada = trim(readline());

// Validar credenciales
if ($usuario_ingresado === $usuario_correcto && $contrasena_ingresada === $contrasena_correcta) {
    echo "¡Acceso concedido! Bienvenido al sistema.\n";
} else {
    echo "Acceso denegado. Usuario o contraseña incorrectos.\n";
}
echo "==================================================\n";
?>
