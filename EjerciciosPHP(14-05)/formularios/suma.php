<?php
$num1 = '';
$num2 = '';
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = isset($_POST['num1']) ? str_replace(',', '.', trim($_POST['num1'])) : '';
    $num2 = isset($_POST['num2']) ? str_replace(',', '.', trim($_POST['num2'])) : '';

    if (is_numeric($num1) && is_numeric($num2)) {
        $n1 = (float)$num1;
        $n2 = (float)$num2;
        $result = $n1 + $n2;
    } else {
        $error = "Por favor, ingrese dos números válidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario: Suma de Dos Números</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Suma de Dos Números</h1>
            <p>Ingrese los valores para calcular su sumatoria total</p>
        </div>

        <form method="POST" action="suma.php">
            <div class="form-group">
                <label class="form-label" for="num1">Primer Número</label>
                <input type="text" inputmode="decimal" id="num1" name="num1" class="form-input" placeholder="Ej. 10.5" required value="<?= htmlspecialchars($num1) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="num2">Segundo Número</label>
                <input type="text" inputmode="decimal" id="num2" name="num2" class="form-input" placeholder="Ej. 5.2" required value="<?= htmlspecialchars($num2) ?>">
            </div>

            <button type="submit" class="btn btn-purple">Calcular Suma</button>
        </form>

        <?php if ($result !== null): ?>
            <div class="result-box result-purple">
                <div class="result-title">Suma Total</div>
                <div class="result-value" style="color: #a5b4fc;"><?= htmlspecialchars($result) ?></div>
                <div class="result-details">
                    <div class="result-row"><span>Operación ejecutada</span> <span><?= htmlspecialchars($num1) ?> + <?= htmlspecialchars($num2) ?></span></div>
                    <div class="result-row"><span>Estado de validación</span> <span style="color: #10b981;">Correcto ✔</span></div>
                </div>
            </div>
        <?php elseif ($error): ?>
            <div class="result-box result-rose">
                <div class="result-title" style="color: #fb7185;">Error de Entrada</div>
                <div class="result-value" style="font-size: 1.25rem; margin-top: 0.5rem;"><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <a href="http://localhost:8000" class="back-link">← Volver al Dashboard Master</a>
    </div>

</body>
</html>
