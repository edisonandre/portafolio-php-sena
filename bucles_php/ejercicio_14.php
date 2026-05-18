<?php
// 14. Mostrar únicamente los números pares del 1 al 50.

echo "Números pares del 1 al 50:\n";
for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 === 0) {
        echo $i . " ";
    }
}
echo "\n";
?>
