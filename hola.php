<?php
echo "ingresa una nota: ";
$nota = trim(fgets(STDIN));

if ($nota >= 4.5) {
    echo "excelente";
} elseif ($nota >= 3) {
    echo "aprueba el estudiante";
} else {
    echo "reprueba el estudiante";
}
?>