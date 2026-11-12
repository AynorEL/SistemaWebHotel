<?php
require __DIR__ . '/../app/nucleo.php';
requiereLogin();
$pagos = (new Pago($conn))->listar();
$total = array_sum(array_column($pagos, 'monto'));
$tituloPagina = 'Pagos';
$paginaActiva = 'pagos';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
?>
<div class="alert alert-warning small aviso-demo">
    Los pagos se registran desde el detalle de cada reserva. Este sistema <strong>no procesa cobros reales</strong>:
    los métodos marcados “(demo)” son solo etiquetas para la demostración.
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Fecha</th><th>Reserva</th><th>Cliente</th><th>Hab.</th><th>Método</th><th>Referencia</th><th class="text-end">Monto</th></tr></thead>
        <tbody>
        <?php foreach ($pagos as $p): ?>
            <tr>
                <td class="small"><?= e($p['fecha_pago']) ?></td>
                <td><a href="reserva.php?id=<?= $p['id_reserva'] ?>">#<?= $p['id_reserva'] ?></a></td>
                <td><?= e($p['cliente']) ?></td>
                <td><?= e($p['numero_habitacion']) ?></td>
                <td><?= e($p['nombre_tipo']) ?></td>
                <td class="small"><?= e($p['referencia']) ?></td>
                <td class="text-end"><?= soles($p['monto']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pagos): ?><tr><td colspan="7" class="text-center text-muted py-4">Sin pagos registrados.</td></tr><?php endif; ?>
        </tbody>
        <tfoot><tr><th colspan="6" class="text-end">Total</th><th class="text-end"><?= soles($total) ?></th></tr></tfoot>
    </table>
</div></div>
<?php require __DIR__ . '/../app/vistas/layouts/pie.php'; ?>
