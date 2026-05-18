<?php
$n1 = '';
$n2 = '';
$n3 = '';
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n1 = isset($_POST['n1']) ? str_replace(',', '.', trim($_POST['n1'])) : '';
    $n2 = isset($_POST['n2']) ? str_replace(',', '.', trim($_POST['n2'])) : '';
    $n3 = isset($_POST['n3']) ? str_replace(',', '.', trim($_POST['n3'])) : '';

    if (is_numeric($n1) && is_numeric($n2) && is_numeric($n3)) {
        $nota1 = (float)$n1;
        $nota2 = (float)$n2;
        $nota3 = (float)$n3;
        
        $promedio = ($nota1 + $nota2 + $nota3) / 3;
        $promedio_red = round($promedio, 2);
        
        $result = [
            'n1' => $nota1,
            'n2' => $nota2,
            'n3' => $nota3,
            'promedio' => $promedio_red,
            'aprobado' => $promedio_red >= 3.0
        ];
    } else {
        $error = "Por favor, ingrese calificaciones numéricas válidas.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario: Promedio de Calificaciones</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Promedio de Calificaciones</h1>
            <p>Ingrese sus tres notas para calcular la media y la aprobación (>= 3.0)</p>
        </div>

        <form method="POST" action="promedio_notas.php">
            <div class="form-group">
                <label class="form-label" for="n1">Nota 1</label>
                <input type="text" inputmode="decimal" id="n1" name="n1" class="form-input" placeholder="Ej. 4.2" required value="<?= htmlspecialchars($n1) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="n2">Nota 2</label>
                <input type="text" inputmode="decimal" id="n2" name="n2" class="form-input" placeholder="Ej. 2.8" required value="<?= htmlspecialchars($n2) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="n3">Nota 3</label>
                <input type="text" inputmode="decimal" id="n3" name="n3" class="form-input" placeholder="Ej. 3.5" required value="<?= htmlspecialchars($n3) ?>">
            </div>

            <button type="submit" class="btn btn-rose">Calcular Promedio</button>
        </form>

        <?php if ($result !== null): ?>
            <div class="result-box <?= $result['aprobado'] ? 'result-emerald' : 'result-rose' ?>">
                <div class="result-title">Promedio Académico</div>
                <div class="result-value" style="color: <?= $result['aprobado'] ? '#34d399' : '#fb7185' ?>;">
                    <?= htmlspecialchars($result['promedio']) ?>
                </div>
                <div class="result-details">
                    <div class="result-row"><span>Estado académico</span> <span style="color: <?= $result['aprobado'] ? '#34d399' : '#fb7185' ?>; font-weight: bold;"><?= $result['aprobado'] ? 'APROBADO 🎉' : 'REPROBADO ❌' ?></span></div>
                    <div class="result-row"><span>Nota 1</span> <span><?= htmlspecialchars($result['n1']) ?></span></div>
                    <div class="result-row"><span>Nota 2</span> <span><?= htmlspecialchars($result['n2']) ?></span></div>
                    <div class="result-row"><span>Nota 3</span> <span><?= htmlspecialchars($result['n3']) ?></span></div>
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
