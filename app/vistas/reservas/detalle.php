<?php $colores = [1 => 'warning text-dark', 2 => 'primary', 3 => 'success', 4 => 'secondary']; ?>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card h-100"><div class="card-body">
            <span class="badge bg-<?= $colores[$estadoActual] ?> mb-2"><?= e($reserva['estado']) ?></span>
            <dl class="row mb-0">
                <dt class="col-5">Cliente</dt><dd class="col-7"><?= e($reserva['cliente']) ?><br><span class="small text-muted">DNI <?= e($reserva['dni']) ?></span></dd>
                <dt class="col-5">Habitación</dt><dd class="col-7"><?= e($reserva['numero_habitacion']) ?> (<?= e($reserva['nom_tipo']) ?>)</dd>
                <dt class="col-5">Llegada</dt><dd class="col-7"><?= e($reserva['fecha_inicio']) ?></dd>
                <dt class="col-5">Salida</dt><dd class="col-7"><?= e($reserva['fecha_salida']) ?> (<?= Reserva::noches($reserva['fecha_inicio'], $reserva['fecha_salida']) ?> noches)</dd>
                <dt class="col-5">Total</dt><dd class="col-7 fw-bold"><?= soles($reserva['precio']) ?></dd>
                <dt class="col-5">Pagado</dt><dd class="col-7 text-success"><?= soles($reserva['pagado']) ?></dd>
                <dt class="col-5">Saldo</dt><dd class="col-7 <?= $saldo > 0 ? 'text-danger fw-bold' : '' ?>"><?= soles($saldo) ?></dd>
                <dt class="col-5">Registró</dt><dd class="col-7">@<?= e($reserva['usuario']) ?></dd>
            </dl>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <?php if ($estadoActual === Reserva::CONFIRMADA): ?>
                    <form method="post"><?= campo_csrf() ?><input type="hidden" name="op" value="checkin"><button class="btn btn-primary"><i class="fa fa-key"></i> Check-in</button></form>
                    <a href="reservas.php?accion=editar&id=<?= $reserva['id_reserva'] ?>" class="btn btn-outline-secondary"><i class="fa fa-pen"></i> Editar</a>
                    <form method="post" data-confirmar="¿Cancelar esta reserva?"><?= campo_csrf() ?><input type="hidden" name="op" value="cancelar"><button class="btn btn-outline-danger">Cancelar reserva</button></form>
                <?php elseif ($estadoActual === Reserva::EN_CURSO): ?>
                    <form method="post"><?= campo_csrf() ?><input type="hidden" name="op" value="checkout"><button class="btn btn-success"><i class="fa fa-door-open"></i> Check-out</button></form>
                    <a href="reservas.php?accion=editar&id=<?= $reserva['id_reserva'] ?>" class="btn btn-outline-secondary"><i class="fa fa-pen"></i> Editar</a>
                <?php endif; ?>
                <a href="reservas.php" class="btn btn-light">Volver</a>
            </div>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Pagos registrados</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Fecha</th><th>Método</th><th>Referencia</th><th class="text-end">Monto</th><?php if (esAdmin()): ?><th></th><?php endif; ?></tr></thead>
                <tbody>
                <?php foreach ($listaPagos as $p): ?>
                    <tr><td class="small"><?= e($p['fecha_pago']) ?></td><td><?= e($p['nombre_tipo']) ?></td><td class="small"><?= e($p['referencia']) ?></td><td class="text-end"><?= soles($p['monto']) ?></td>
                    <?php if (esAdmin()): ?><td><form method="post" data-confirmar="¿Eliminar este pago?"><?= campo_csrf() ?><input type="hidden" name="op" value="eliminar_pago"><input type="hidden" name="id_pago" value="<?= $p['id_pago'] ?>"><button class="btn btn-sm btn-link text-danger p-0"><i class="fa fa-trash"></i></button></form></td><?php endif; ?></tr>
                <?php endforeach; ?>
                <?php if (!$listaPagos): ?><tr><td colspan="5" class="text-muted text-center py-3">Aún no hay pagos.</td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div>
        <?php if ($saldo > 0 && $estadoActual !== Reserva::CANCELADA): ?>
        <div class="card">
            <div class="card-header bg-white fw-semibold">Registrar pago</div>
            <div class="card-body">
                <div class="alert alert-warning small aviso-demo">
                    <strong>Modo demostración:</strong> aquí solo se <em>anota</em> un pago recibido en recepción.
                    No se conecta a ningún banco ni pasarela y no se cobra dinero real.
                </div>
                <form method="post" class="row g-2">
                    <?= campo_csrf() ?><input type="hidden" name="op" value="pago">
                    <div class="col-sm-4"><label class="form-label small">Monto</label><input type="number" step="0.01" min="0.01" max="<?= $saldo ?>" name="monto" value="<?= $saldo ?>" class="form-control" required></div>
                    <div class="col-sm-4"><label class="form-label small">Método</label><select name="tipo" class="form-select">
                        <?php foreach ($tiposPago as $t): ?><option value="<?= $t['id_tipo_pago'] ?>"><?= e($t['nombre_tipo']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-sm-4"><label class="form-label small">Referencia (opcional)</label><input name="referencia" maxlength="40" class="form-control" placeholder="N° operación"></div>
                    <div class="col-12"><button class="btn btn-success"><i class="fa fa-cash-register"></i> Registrar pago</button></div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
