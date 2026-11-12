<?php
require __DIR__ . '/../app/nucleo.php';
requiereLogin();
$reservas = new Reserva($conn);
$r = $reservas->resumen();
$proximas = array_slice(array_filter($reservas->listar(), fn($x) => in_array((int) $x['fk_id_estados_reserva'], [1, 2])), 0, 6);

$tituloPagina = 'Panel';
$paginaActiva = 'dashboard';
$accionesCabecera = '<a href="reservas.php?accion=nueva" class="btn btn-primary"><i class="fa fa-plus"></i> Nueva reserva</a>';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
$kpis = [
    ['Habitaciones ocupadas', $r['ocupadas'] . ' / ' . $r['total_habitaciones'], 'fa-bed', 'primary'],
    ['Disponibles', $r['disponibles'], 'fa-door-open', 'success'],
    ['Reservas por llegar', $r['pendientes'], 'fa-calendar-day', 'warning'],
    ['Ingresos hoy', soles($r['ingresos_hoy']), 'fa-coins', 'info'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($kpis as [$titulo, $valor, $icono, $color]): ?>
        <div class="col-6 col-xl-3">
            <div class="card tarjeta-kpi h-100">
                <div class="card-body">
                    <div class="text-<?= $color ?> mb-1"><i class="fa <?= $icono ?>"></i> <span class="small text-muted"><?= $titulo ?></span></div>
                    <div class="valor"><?= e($valor) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Reservas activas y próximas</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Cliente</th><th>Hab.</th><th>Fechas</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($proximas as $x): ?>
                        <tr>
                            <td><?= e($x['cliente']) ?></td>
                            <td><?= e($x['numero_habitacion']) ?></td>
                            <td class="small"><?= e($x['fecha_inicio']) ?> → <?= e($x['fecha_salida']) ?></td>
                            <td><span class="badge bg-<?= (int) $x['fk_id_estados_reserva'] === 2 ? 'primary' : 'warning text-dark' ?>"><?= e($x['estado']) ?></span></td>
                            <td><a href="reserva.php?id=<?= $x['id_reserva'] ?>" class="btn btn-sm btn-outline-primary">Ver</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$proximas): ?><tr><td colspan="5" class="text-muted text-center py-4">No hay reservas activas.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Hoy</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">Llegadas previstas <strong><?= $r['llegadas_hoy'] ?></strong></li>
                <li class="list-group-item d-flex justify-content-between">Salidas previstas <strong><?= $r['salidas_hoy'] ?></strong></li>
                <li class="list-group-item d-flex justify-content-between">Ingresos del mes <strong><?= soles($r['ingresos_mes']) ?></strong></li>
            </ul>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../app/vistas/layouts/pie.php'; ?>
