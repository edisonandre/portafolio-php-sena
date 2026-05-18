<?php
$usuario = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $clave = isset($_POST['clave']) ? $_POST['clave'] : '';

    $usuario_correcto = 'admin';
    $clave_correcta = 'secreto123';

    if ($usuario === $usuario_correcto && $clave === $clave_correcta) {
        $result = [
            'success' => true,
            'message' => '¡Acceso concedido! Bienvenido al sistema.'
        ];
    } else {
        $result = [
            'success' => false,
            'message' => 'Acceso denegado. Credenciales incorrectas.'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario: Login Simple</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Acceso al Sistema</h1>
            <p>Ingrese sus credenciales de seguridad de administrador</p>
        </div>

        <form method="POST" action="login_simple.php">
            <div class="form-group">
                <label class="form-label" for="usuario">Nombre de Usuario</label>
                <input type="text" id="usuario" name="usuario" class="form-input" placeholder="Ej. admin" required value="<?= htmlspecialchars($usuario) ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" class="form-input" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-cyan">Iniciar Sesión</button>
        </form>

        <?php if ($result !== null): ?>
            <div class="result-box <?= $result['success'] ? 'result-emerald' : 'result-rose' ?>">
                <div class="result-title">Control de Acceso</div>
                <div class="result-value" style="font-size: 1.5rem; margin-top: 0.5rem; color: <?= $result['success'] ? '#34d399' : '#fb7185' ?>;">
                    <?= $result['success'] ? 'CONCEDIDO ✔' : 'DENEGADO ❌' ?>
                </div>
                <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.5rem;"><?= htmlspecialchars($result['message']) ?></p>
            </div>
        <?php endif; ?>

        <a href="http://localhost:8000" class="back-link">← Volver al Dashboard Master</a>
    </div>

</body>
</html>
