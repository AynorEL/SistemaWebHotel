<?php
require __DIR__ . '/../app/nucleo.php';
if (usuarioActual()) redirigir('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $datos = (new Usuario($conn))->autenticar(post('usuario'), $_POST['password'] ?? '');
    if ($datos) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $datos;
        flash('success', '¡Bienvenido(a), ' . $datos['nombre'] . '!');
        redirigir('dashboard.php');
    }
    $error = 'Usuario o contraseña incorrectos, o la cuenta está inactiva.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Sistema Hotel</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: linear-gradient(135deg, #0d6efd 0%, #6c63ff 100%); padding: 16px; }
        .caja { max-width: 380px; width: 100%; border-radius: 1rem; }
    </style>
</head>
<body>
<div class="card caja shadow-lg">
    <div class="card-body p-4">
        <div class="text-center mb-3">
            <i class="fa fa-hotel fa-2x text-primary"></i>
            <h1 class="h4 mt-2 mb-0">Sistema Hotel</h1>
            <p class="text-muted small">Gestión de reservas, habitaciones y pagos</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="login.php">
            <?= campo_csrf() ?>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Usuario" required autofocus value="<?= e(post('usuario')) ?>">
                <label for="usuario">Usuario</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
                <label for="password">Contraseña</label>
            </div>
            <button class="btn btn-primary w-100 py-2">Iniciar sesión</button>
        </form>
        <div class="alert alert-warning small mt-3 mb-0 aviso-demo">
            <strong>Cuentas de demostración</strong><br>
            Administrador: <code>admin</code> / <code>Admin123</code><br>
            Recepción: <code>recepcion</code> / <code>Recepcion123</code>
        </div>
    </div>
</div>
</body>
</html>
