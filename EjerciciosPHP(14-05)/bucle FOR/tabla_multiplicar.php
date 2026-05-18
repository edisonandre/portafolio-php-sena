<?php
echo "==================================================\n";
echo "           TABLA DE MULTIPLICAR                   \n";
echo "==================================================\n";

// Solicitar número
echo "Ingrese un número para ver su tabla: ";
$num = (int) readline();

echo "--------------------------------------------------\n";
echo "Tabla de multiplicar del " . $num . ":\n";

// Bucle para multiplicar del 1 al 10
for ($i = 1; $i <= 10; $i++) {
    $resultado = $num * $i;
    echo $num . " x " . $i . " = " . $resultado . "\n";
}
echo "==================================================\n";
?>
