<?php
/**
 * Ejercicio 1: Suma de dos números ingresados por el usuario.
 */

// Limpiar la pantalla de la terminal (opcional pero elegante)
echo "\033[2J\033[;H";

echo "==================================================\n";
echo "           CALCULADORA DE SUMA (PHP CLI)          \n";
echo "==================================================\n";

// Solicitar el primer número
echo "Ingrese el primer número: ";
$input1 = readline();
// Reemplazar coma por punto para soportar decimales con ambos formatos
$input1 = str_replace(',', '.', trim($input1));

// Solicitar el segundo número
echo "Ingrese el segundo número: ";
$input2 = readline();
$input2 = str_replace(',', '.', trim($input2));

// Validar que sean números
if (!is_numeric($input1) || !is_numeric($input2)) {
    echo "\n[ERROR] Por favor, ingrese valores numéricos válidos.\n";
    echo "==================================================\n";
    exit(1);
}

// Convertir a tipo float
$num1 = (float)$input1;
$num2 = (float)$input2;

// Realizar la operación
$suma = $num1 + $num2;

// Mostrar el resultado de manera elegante
echo "\n==================================================\n";
echo "                   RESULTADO                      \n";
echo "--------------------------------------------------\n";
echo "  Primer número : $num1\n";
echo "  Segundo número: $num2\n";
echo "  Operación     : $num1 + $num2\n";
echo "  Resultado     : \033[1;32m" . $suma . "\033[0m\n"; // Verde brillante en la terminal
echo "==================================================\n";
?>
