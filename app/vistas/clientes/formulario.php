<?php foreach ($errores as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
<div class="card" style="max-width:720px">
    <div class="card-body">
        <form method="post" action="<?= e($accionFormulario ?? '') ?>">
            <?= campo_csrf() ?>
            <input type="hidden" name="id" value="<?= e($form['id'] ?? '') ?>">
            <?= $camposExtraInicio ?? '' ?>
            <div class="row g-3">
                <div class="col-sm-4"><label class="form-label">DNI</label>
                    <input name="dni" class="form-control" inputmode="numeric" pattern="\d{8,9}" maxlength="9" required value="<?= e($form['dni'] ?? '') ?>"></div>
                <div class="col-sm-4"><label class="form-label">Nombres</label>
                    <input name="nombres" class="form-control" maxlength="50" required value="<?= e($form['nombres'] ?? '') ?>"></div>
                <div class="col-sm-4"><label class="form-label">Apellidos</label>
                    <input name="apellidos" class="form-control" maxlength="50" required value="<?= e($form['apellidos'] ?? '') ?>"></div>
                <div class="col-sm-4"><label class="form-label">Celular</label>
                    <input name="celular" class="form-control" inputmode="numeric" pattern="\d{9}" maxlength="9" value="<?= e($form['celular'] ?? '') ?>"></div>
                <div class="col-sm-8"><label class="form-label">Correo</label>
                    <input type="email" name="correo" class="form-control" maxlength="80" value="<?= e($form['correo'] ?? '') ?>"></div>
                <div class="col-12"><label class="form-label">Dirección</label>
                    <input name="direccion" class="form-control" maxlength="100" value="<?= e($form['direccion'] ?? '') ?>"></div>
            </div>
            <?= $camposExtraFin ?? '' ?>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary">Guardar</button>
                <a href="<?= e($urlCancelar ?? 'javascript:history.back()') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
