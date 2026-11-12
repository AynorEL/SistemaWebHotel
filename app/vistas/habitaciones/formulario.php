<?php foreach ($errores as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
<div class="card" style="max-width:640px">
    <div class="card-body">
        <form method="post" action="habitaciones.php">
            <?= campo_csrf() ?>
            <input type="hidden" name="id" value="<?= e($form['id_habitacion'] ?? '') ?>">
            <div class="row g-3">
                <div class="col-sm-4"><label class="form-label">Número</label>
                    <input type="number" min="1" name="numero" class="form-control" required value="<?= e($form['numero_habitacion'] ?? '') ?>"></div>
                <div class="col-sm-4"><label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select" required><option value="">Elegir…</option>
                        <?php foreach ($tipos as $t): ?><option value="<?= $t['id_tipo'] ?>" <?= ($form['fk_id_tipo'] ?? 0) == $t['id_tipo'] ? 'selected' : '' ?>><?= e($t['nom_tipo']) ?> (<?= soles($t['precio_noche']) ?>)</option><?php endforeach; ?>
                    </select></div>
                <div class="col-sm-4"><label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <?php foreach ($estados as $s): ?><option value="<?= $s['id_estado_habitacion'] ?>" <?= ($form['fk_id_estado_habitacion'] ?? 0) == $s['id_estado_habitacion'] ? 'selected' : '' ?>><?= e($s['nombre_estado']) ?></option><?php endforeach; ?>
                    </select></div>
                <div class="col-12"><label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3" maxlength="500" required><?= e($form['descripcion'] ?? '') ?></textarea></div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary">Guardar</button>
                <a href="habitaciones.php" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
