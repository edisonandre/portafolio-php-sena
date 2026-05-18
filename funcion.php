<?php
//funcion con valor por fefecto
function saludar($nombre = "mundo") {
    return "!Hola, " . $nombre . "! \n";
}
echo saludar("Sena \n"); // !Hola, Sena!
echo saludar(); // !Hola, mundo!

//funcion tipada (PHP 7+)
function suma (int $a, int $b): int {
    return $a + $b;
}
echo suma (6,2); 
echo "\n";
// funciion flacha (PHP 7.4+)
$doble = fn($n) => $n *2;
echo $doble(5); //10
?>