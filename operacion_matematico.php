<?php
$my_int = 7;
$my_int = $my_int + 4;
echo $my_int . "\n";
echo $my_int - 2 . "\n";
echo $my_int . "\n";

echo "escribe un numero decimal\n";
$my_double = trim(fgets(STDIN));
echo gettype($my_double);
echo $my_int + $my_double;
?>