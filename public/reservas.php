<?php
require __DIR__ . '/../app/nucleo.php';
requiereLogin();
$modelo = new Reserva($conn);
$habitaciones = new Habitacion($conn);
$clientes = new Cliente($conn);
$accion = $_GET['accion'] ?? '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) post('id') ?: null;
    $form = [
        'id_reserva' => $id,
        'fk_id_cliente' => (int) post('id_cliente'),
        'fk_id_habitacion' => (int) post('id_habitacion'),
        'fecha_inicio' => post('fecha_inicio'),
        'fecha_salida' => post('fecha_salida'),
        'precio' => post('precio'),
    ];
    $hab = $habitaciones->obtener($form['fk_id_habitacion']);
    $fechaValida = fn($f) => (bool) DateTime::createFromFormat('Y-m-d', $f);
    if (!$clientes->obtener($form['fk_id_cliente'])) $errores[] = 'Selecciona un cliente.';
    if (!$hab) $errores[] = 'Selecciona una habitación.';
    if (!$fechaValida($form['fecha_inicio']) || !$fechaValida($form['fecha_salida'])) {
        $errores[] = 'Ingresa fechas válidas.';
    } elseif (Reserva::noches($form['fecha_inicio'], $form['fecha_salida']) < 1) {
        $errores[] = 'La fecha de salida debe ser al menos un día después de la llegada.';
    } elseif (!$id && $form['fecha_inicio'] < date('Y-m-d')) {
        $errores[] = 'No se pueden crear reservas con llegada en el pasado.';
    }
    if ($hab && (int) $hab['fk_id_estado_habitacion'] === Habitacion::MANTENIMIENTO) $errores[] = 'La habitación está en mantenimiento.';
    if (!$errores && $modelo->hayCruce($form['fk_id_habitacion'], $form['fecha_inicio'], $form['fecha_salida'], (int) $id)) {
        $errores[] = 'La habitación ya está reservada en esas fechas. Elige otra habitación u otras fechas.';
    }
    $precio = $form['precio'] === '' && $hab
        ? Reserva::noches($form['fecha_inicio'], $form['fecha_salida']) * (float) $hab['precio_noche']
        : (float) $form['precio'];
    if (!$errores && $precio <= 0) $errores[] = 'El precio total debe ser mayor a cero.';
    if (!$errores) {
        $nuevoId = $modelo->guardar($id, $form['fk_id_cliente'], usuarioActual()['id'], $form['fk_id_habitacion'], $precio, $form['fecha_inicio'], $form['fecha_salida']);
        flash('success', $id ? 'Reserva actualizada.' : 'Reserva #' . $nuevoId . ' creada.');
        redirigir('reserva.php?id=' . $nuevoId);
    }
    $accion = $id ? 'editar' : 'nueva';
}

$paginaActiva = 'reservas';
if ($accion === 'nueva' || $accion === 'editar') {
    if (!isset($form)) {
        if ($accion === 'editar') {
            $form = $modelo->obtener((int) ($_GET['id'] ?? 0));
            if (!$form || in_array((int) $form['fk_id_estados_reserva'], [Reserva::FINALIZADA, Reserva::CANCELADA])) {
                flash('warning', 'Esa reserva no se puede editar.');
                redirigir('reservas.php');
            }
        } else {
            $form = ['fk_id_cliente' => (int) ($_GET['cliente'] ?? 0), 'fk_id_habitacion' => (int) ($_GET['habitacion'] ?? 0),
                     'fecha_inicio' => date('Y-m-d'), 'fecha_salida' => date('Y-m-d', strtotime('+1 day')), 'precio' => ''];
        }
    }
    $listaClientes = $clientes->listar();
    $listaHabitaciones = array_filter($habitaciones->todas(), fn($h) => (int) $h['fk_id_estado_habitacion'] !== Habitacion::MANTENIMIENTO);
    $tituloPagina = $accion === 'editar' ? 'Editar reserva #' . $form['id_reserva'] : 'Nueva reserva';
    require __DIR__ . '/../app/vistas/layouts/encabezado.php';
    require __DIR__ . '/../app/vistas/reservas/formulario.php';
    require __DIR__ . '/../app/vistas/layouts/pie.php';
    exit;
}

$fEstado = (int) ($_GET['estado'] ?? 0);
$busqueda = trim($_GET['q'] ?? '');
$reservas = $modelo->listar($fEstado, $busqueda);
$estados = $modelo->estados();
$tituloPagina = 'Reservas';
$accionesCabecera = '<a href="reservas.php?accion=nueva" class="btn btn-primary"><i class="fa fa-plus"></i> Nueva reserva</a>';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
require __DIR__ . '/../app/vistas/reservas/index.php';
require __DIR__ . '/../app/vistas/layouts/pie.php';
