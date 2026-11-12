<?php
require __DIR__ . '/../app/nucleo.php';
requiereLogin();
$modelo = new Habitacion($conn);
$accion = $_GET['accion'] ?? '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = post('op');
    if ($op === 'eliminar') {
        $ok = $modelo->eliminar((int) post('id'));
        flash($ok ? 'success' : 'warning', $ok ? 'Habitación eliminada.' : 'No se puede eliminar: la habitación tiene reservas registradas. Puedes ponerla en Mantenimiento.');
        redirigir('habitaciones.php');
    }
    if ($op === 'precio' && esAdmin()) {
        foreach ($_POST['precio'] ?? [] as $idTipo => $precio) {
            if (is_numeric($precio) && $precio >= 0) $modelo->actualizarPrecioTipo((int) $idTipo, (float) $precio);
        }
        flash('success', 'Tarifas actualizadas.');
        redirigir('habitaciones.php');
    }
    // crear / editar
    $id = (int) post('id') ?: null;
    $numero = (int) post('numero');
    $descripcion = post('descripcion');
    $tipo = (int) post('tipo');
    $estado = (int) post('estado');
    if ($numero <= 0) $errores[] = 'El número de habitación debe ser mayor a cero.';
    if ($descripcion === '') $errores[] = 'Escribe una descripción.';
    if ($tipo <= 0 || $estado <= 0) $errores[] = 'Selecciona tipo y estado.';
    if (!$errores && $modelo->numeroExiste($numero, (int) $id)) $errores[] = "Ya existe la habitación $numero.";
    if (!$errores) {
        $modelo->guardar($id, $numero, $descripcion, $tipo, $estado);
        flash('success', $id ? 'Habitación actualizada.' : 'Habitación creada.');
        redirigir('habitaciones.php');
    }
    $accion = $id ? 'editar' : 'nueva';
    $form = ['id_habitacion' => $id, 'numero_habitacion' => $numero, 'descripcion' => $descripcion, 'fk_id_tipo' => $tipo, 'fk_id_estado_habitacion' => $estado];
}

$tipos = $modelo->tipos();
$estados = $modelo->estados();
$tituloPagina = 'Habitaciones';
$paginaActiva = 'habitaciones';

if ($accion === 'nueva' || $accion === 'editar') {
    $form ??= $accion === 'editar' ? $modelo->obtener((int) ($_GET['id'] ?? 0)) : ['fk_id_estado_habitacion' => 1];
    if (!$form) { flash('danger', 'Habitación no encontrada.'); redirigir('habitaciones.php'); }
    $tituloPagina = $accion === 'editar' ? 'Editar habitación' : 'Nueva habitación';
    require __DIR__ . '/../app/vistas/layouts/encabezado.php';
    require __DIR__ . '/../app/vistas/habitaciones/formulario.php';
    require __DIR__ . '/../app/vistas/layouts/pie.php';
    exit;
}

$busqueda = trim($_GET['q'] ?? '');
$fTipo = (int) ($_GET['tipo'] ?? 0);
$fEstado = (int) ($_GET['estado'] ?? 0);
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));
[$habitaciones, $total] = $modelo->listar($busqueda, $fTipo, $fEstado, $pagina, 10);
$totalPaginas = max(1, (int) ceil($total / 10));
$accionesCabecera = '<a href="habitaciones.php?accion=nueva" class="btn btn-primary"><i class="fa fa-plus"></i> Nueva habitación</a>';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
require __DIR__ . '/../app/vistas/habitaciones/index.php';
require __DIR__ . '/../app/vistas/layouts/pie.php';
