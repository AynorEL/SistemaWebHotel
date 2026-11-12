<?php
require __DIR__ . '/../app/nucleo.php';
requiereLogin();
$modelo = new Reserva($conn);
$pagos = new Pago($conn);
$id = (int) ($_GET['id'] ?? 0);
$reserva = $modelo->obtener($id);
if (!$reserva) { flash('danger', 'Reserva no encontrada.'); redirigir('reservas.php'); }
$estadoActual = (int) $reserva['fk_id_estados_reserva'];
$saldo = round($reserva['precio'] - $reserva['pagado'], 2);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = post('op');
    $transiciones = [
        'checkin'  => [[Reserva::CONFIRMADA], Reserva::EN_CURSO, 'Check-in registrado. La habitación quedó Ocupada.'],
        'checkout' => [[Reserva::EN_CURSO], Reserva::FINALIZADA, 'Check-out registrado. La habitación quedó Disponible.'],
        'cancelar' => [[Reserva::CONFIRMADA], Reserva::CANCELADA, 'Reserva cancelada.'],
    ];
    if (isset($transiciones[$op])) {
        [$desde, $hacia, $msg] = $transiciones[$op];
        if (in_array($estadoActual, $desde, true)) {
            if ($op === 'checkout' && $saldo > 0) {
                flash('warning', 'Antes del check-out registra el saldo pendiente de ' . soles($saldo) . '.');
            } else {
                $modelo->cambiarEstado($id, $hacia);
                flash('success', $msg);
            }
        }
    } elseif ($op === 'pago') {
        $monto = (float) post('monto');
        $tipo = (int) post('tipo');
        if ($estadoActual === Reserva::CANCELADA) {
            flash('danger', 'No se registran pagos en reservas canceladas.');
        } elseif ($monto <= 0 || $monto > $saldo + 0.001) {
            flash('danger', 'El monto debe ser mayor a cero y no superar el saldo (' . soles($saldo) . ').');
        } else {
            $ref = post('referencia') ?: ('DEMO-' . strtoupper(bin2hex(random_bytes(3))));
            $pagos->registrar($id, $tipo, $monto, mb_substr($ref, 0, 40));
            flash('success', 'Pago de ' . soles($monto) . ' registrado.');
        }
    } elseif ($op === 'eliminar_pago' && esAdmin()) {
        $pagos->eliminar((int) post('id_pago'));
        flash('success', 'Pago eliminado.');
    }
    redirigir('reserva.php?id=' . $id);
}

$listaPagos = $pagos->deReserva($id);
$tiposPago = $pagos->tipos();
$tituloPagina = 'Reserva #' . $id;
$paginaActiva = 'reservas';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
require __DIR__ . '/../app/vistas/reservas/detalle.php';
require __DIR__ . '/../app/vistas/layouts/pie.php';
