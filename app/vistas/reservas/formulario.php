<?php foreach ($errores as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
<div class="card" style="max-width:760px"><div class="card-body">
    <form method="post" action="reservas.php" id="formReserva">
        <?= campo_csrf() ?>
        <input type="hidden" name="id" value="<?= e($form['id_reserva'] ?? '') ?>">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label d-flex justify-content-between">Cliente
                    <a href="clientes.php?accion=nuevo&volver=reserva" class="small">+ Registrar cliente nuevo</a></label>
                <select name="id_cliente" class="form-select" required><option value="">Elegir cliente…</option>
                    <?php foreach ($listaClientes as $c): ?><option value="<?= $c['id_cliente'] ?>" <?= ($form['fk_id_cliente'] ?? 0) == $c['id_cliente'] ? 'selected' : '' ?>><?= e($c['apellidos'] . ', ' . $c['nombres'] . ' — DNI ' . $c['dni']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Habitación</label>
                <select name="id_habitacion" class="form-select" required><option value="" data-precio="0">Elegir habitación…</option>
                    <?php foreach ($listaHabitaciones as $h): ?><option value="<?= $h['id_habitacion'] ?>" data-precio="<?= e($h['precio_noche']) ?>" <?= ($form['fk_id_habitacion'] ?? 0) == $h['id_habitacion'] ? 'selected' : '' ?>><?= e($h['numero_habitacion'] . ' · ' . $h['nom_tipo'] . ' · ' . soles($h['precio_noche']) . '/noche · ' . $h['nombre_estado']) ?></option><?php endforeach; ?>
                </select>
                <div class="form-text">Si la habitación ya está reservada en esas fechas el sistema lo avisará.</div>
            </div>
            <div class="col-6"><label class="form-label">Llegada</label><input type="date" name="fecha_inicio" class="form-control" required value="<?= e($form['fecha_inicio'] ?? '') ?>"></div>
            <div class="col-6"><label class="form-label">Salida</label><input type="date" name="fecha_salida" class="form-control" required value="<?= e($form['fecha_salida'] ?? '') ?>"></div>
            <div class="col-sm-6"><label class="form-label">Precio total (S/)</label>
                <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= e($form['precio'] ?? '') ?>">
                <div class="form-text" id="infoNoches">Se calcula según noches × tarifa; puedes ajustarlo.</div></div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary">Guardar reserva</button>
            <a href="reservas.php" class="btn btn-light">Cancelar</a>
        </div>
    </form>
</div></div>
