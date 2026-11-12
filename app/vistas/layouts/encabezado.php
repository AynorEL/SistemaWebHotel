<?php
/** @var string $tituloPagina  @var string $paginaActiva */
$u = usuarioActual();
$menu = [
    'dashboard'    => ['dashboard.php', 'fa-gauge', 'Panel'],
    'reservas'     => ['reservas.php', 'fa-calendar-check', 'Reservas'],
    'habitaciones' => ['habitaciones.php', 'fa-bed', 'Habitaciones'],
    'clientes'     => ['clientes.php', 'fa-address-book', 'Clientes'],
    'pagos'        => ['pagos.php', 'fa-money-bill-wave', 'Pagos'],
];
if (esAdmin()) {
    $menu['usuarios'] = ['usuarios.php', 'fa-users-gear', 'Usuarios'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina ?? 'Sistema Hotel') ?> · Sistema Hotel</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary d-lg-none sticky-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#barraLateral" aria-label="Abrir menú">
            <i class="fa fa-bars"></i>
        </button>
        <span class="navbar-brand mb-0"><i class="fa fa-hotel"></i> Sistema Hotel</span>
    </div>
</nav>
<div class="d-flex">
    <aside class="offcanvas-lg offcanvas-start barra-lateral bg-primary text-white" tabindex="-1" id="barraLateral">
        <div class="offcanvas-header d-lg-none">
            <h5 class="offcanvas-title">Menú</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#barraLateral"></button>
        </div>
        <div class="p-3 d-flex flex-column h-100 w-100">
            <a href="dashboard.php" class="marca d-none d-lg-block mb-4"><i class="fa fa-hotel"></i> Sistema Hotel</a>
            <nav class="nav flex-column gap-1">
                <?php foreach ($menu as $clave => [$url, $icono, $texto]): ?>
                    <a class="nav-link <?= ($paginaActiva ?? '') === $clave ? 'active' : '' ?>" href="<?= $url ?>">
                        <i class="fa <?= $icono ?> fa-fw"></i> <?= $texto ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="mt-auto pt-4 small">
                <div class="fw-semibold"><?= e($u['nombre']) ?></div>
                <div class="opacity-75 mb-2"><?= e($u['cargo']) ?> · @<?= e($u['usuario']) ?></div>
                <a href="logout.php" class="btn btn-sm btn-outline-light w-100"><i class="fa fa-right-from-bracket"></i> Cerrar sesión</a>
            </div>
        </div>
    </aside>
    <main class="contenido flex-grow-1 p-3 p-lg-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 mb-0"><?= e($tituloPagina ?? '') ?></h1>
            <?= $accionesCabecera ?? '' ?>
        </div>
        <?php foreach (obtenerFlash() as $f): ?>
            <div class="alert alert-<?= e($f['tipo']) ?> alert-dismissible fade show">
                <?= e($f['mensaje']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endforeach; ?>
