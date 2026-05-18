<?php
// 12. Mostrar la tabla de multiplicar de un número ingresado por el usuario.

echo "Ingrese un número para ver su tabla de multiplicar: ";
$numero = (int)readline();

echo "\nTabla del $numero:\n";
for ($i = 1; $i <= 10; $i++) {
    echo "$numero x $i = " . ($numero * $i) . "\n";
}
?>
