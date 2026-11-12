<?php $colores = [1 => 'warning text-dark', 2 => 'primary', 3 => 'success', 4 => 'secondary']; ?>
<form class="row g-2 mb-3" method="get">
    <div class="col-12 col-md-6"><input name="q" value="<?= e($busqueda) ?>" class="form-control" placeholder="Buscar por cliente, DNI o habitación"></div>
    <div class="col-8 col-md-4"><select name="estado" class="form-select"><option value="0">Todos los estados</option>
        <?php foreach ($estados as $s): ?><option value="<?= $s['id_estado_reserva'] ?>" <?= $fEstado == $s['id_estado_reserva'] ? 'selected' : '' ?>><?= e($s['nombre']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-4 col-md-2"><button class="btn btn-outline-primary w-100"><i class="fa fa-filter"></i></button></div>
</form>
<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Cliente</th><th>Hab.</th><th>Llegada</th><th>Salida</th><th>Total</th><th>Pagado</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($reservas as $r): ?>
            <tr>
                <td><?= $r['id_reserva'] ?></td>
                <td><?= e($r['cliente']) ?><div class="small text-muted"><?= e($r['dni']) ?></div></td>
                <td><?= e($r['numero_habitacion']) ?> <span class="small text-muted"><?= e($r['nom_tipo']) ?></span></td>
                <td><?= e($r['fecha_inicio']) ?></td>
                <td><?= e($r['fecha_salida']) ?></td>
                <td><?= soles($r['precio']) ?></td>
                <td class="<?= $r['pagado'] >= $r['precio'] ? 'text-success' : 'text-danger' ?>"><?= soles($r['pagado']) ?></td>
                <td><span class="badge bg-<?= $colores[$r['fk_id_estados_reserva']] ?? 'dark' ?>"><?= e($r['estado']) ?></span></td>
                <td><a href="reserva.php?id=<?= $r['id_reserva'] ?>" class="btn btn-sm btn-outline-primary">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$reservas): ?><tr><td colspan="9" class="text-center text-muted py-4">No hay reservas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>
