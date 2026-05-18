<?php
// 15. Crear un contador regresivo de 20 a 1 simulando un lanzamiento.

echo "Iniciando cuenta regresiva para el lanzamiento...\n";
for ($i = 20; $i >= 1; $i--) {
    echo $i . "\n";
    usleep(500000); // Pausa de 0.5 segundos (500,000 microsegundos)
}

echo "¡Despegue! 🚀\n";
?>
