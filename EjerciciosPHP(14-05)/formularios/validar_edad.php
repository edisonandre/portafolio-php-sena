<?php
$edad = '';
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $edad = isset($_POST['edad']) ? trim($_POST['edad']) : '';

    if (is_numeric($edad)) {
        $e = (int)$edad;
        if ($e < 0) {
            $error = "La edad no puede ser un valor negativo.";
        } else {
            $result = [
                'es_mayor' => $e >= 18,
                'edad' => $e
            ];
        }
    } else {
        $error = "Por favor, ingrese una edad numérica válida.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario: Validar Edad</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Verificación de Edad</h1>
            <p>Ingrese su edad para determinar su mayoría de edad legal</p>
        </div>

        <form method="POST" action="validar_edad.php">
            <div class="form-group">
                <label class="form-label" for="edad">Su Edad (en años)</label>
                <input type="number" id="edad" name="edad" class="form-input" min="0" max="150" placeholder="Ej. 20" required value="<?= htmlspecialchars($edad) ?>">
            </div>

            <button type="submit" class="btn btn-emerald">Verificar Estado</button>
        </form>

        <?php if ($result !== null): ?>
            <div class="result-box result-emerald">
                <div class="result-title">Clasificación</div>
                <div class="result-value" style="color: #34d399; font-size: 2rem;">
                    <?= $result['es_mayor'] ? 'MAYOR DE EDAD' : 'MENOR DE EDAD' ?>
                </div>
                <div class="result-details">
                    <div class="result-row"><span>Edad ingresada</span> <span><?= htmlspecialchars($result['edad']) ?> años</span></div>
                    <div class="result-row"><span>Condición aplicada</span> <span><?= $result['es_mayor'] ? 'Edad >= 18' : 'Edad < 18' ?></span></div>
                    <div class="result-row"><span>Estado legal</span> <span><?= $result['es_mayor'] ? 'Acceso libre' : 'Requiere supervisión' ?></span></div>
                </div>
            </div>
        <?php elseif ($error): ?>
            <div class="result-box result-rose">
                <div class="result-title" style="color: #fb7185;">Error de Validación</div>
                <div class="result-value" style="font-size: 1.25rem; margin-top: 0.5rem;"><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <a href="http://localhost:8000" class="back-link">← Volver al Dashboard Master</a>
    </div>

</body>
</html>
