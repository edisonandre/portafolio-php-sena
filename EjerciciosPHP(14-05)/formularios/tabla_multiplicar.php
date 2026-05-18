<?php
$num = '';
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num = isset($_POST['num']) ? trim($_POST['num']) : '';

    if (is_numeric($num)) {
        $n = (int)$num;
        $result = [];
        for ($i = 1; $i <= 10; $i++) {
            $result[] = [
                'factor' => $i,
                'producto' => $n * $i
            ];
        }
    } else {
        $error = "Por favor, ingrese un número entero válido.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario: Tabla de Multiplicar</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Tabla de Multiplicar</h1>
            <p>Ingrese un número entero para generar su tabla del 1 al 10</p>
        </div>

        <form method="POST" action="tabla_multiplicar.php">
            <div class="form-group">
                <label class="form-label" for="num">Ingrese el Número</label>
                <input type="number" id="num" name="num" class="form-input" placeholder="Ej. 7" required value="<?= htmlspecialchars($num) ?>">
            </div>

            <button type="submit" class="btn btn-amber">Generar Tabla</button>
        </form>

        <?php if ($result !== null): ?>
            <div class="result-box result-amber">
                <div class="result-title" style="color: #fbbf24; margin-bottom: 1rem;">Tabla del <?= htmlspecialchars($num) ?></div>
                
                <table class="table-result">
                    <tbody>
                        <?php foreach ($result as $row): ?>
                            <tr>
                                <td style="text-align: right; color: var(--text-secondary);"><?= htmlspecialchars($num) ?></td>
                                <td style="text-align: center; color: var(--text-muted);">x</td>
                                <td style="text-align: left; color: var(--text-secondary);"><?= htmlspecialchars($row['factor']) ?></td>
                                <td style="text-align: center; color: var(--text-muted);">=</td>
                                <td style="text-align: right; font-weight: 700; color: #fbbf24;"><?= htmlspecialchars($row['producto']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
