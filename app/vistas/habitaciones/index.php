<?php $colores = [1 => 'success', 2 => 'danger', 3 => 'secondary']; ?>
<form class="row g-2 mb-3" method="get">
    <div class="col-12 col-md-5"><input name="q" value="<?= e($busqueda) ?>" class="form-control" placeholder="Buscar por número o descripción"></div>
    <div class="col-6 col-md-3">
        <select name="tipo" class="form-select"><option value="0">Todos los tipos</option>
            <?php foreach ($tipos as $t): ?><option value="<?= $t['id_tipo'] ?>" <?= $fTipo == $t['id_tipo'] ? 'selected' : '' ?>><?= e($t['nom_tipo']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="estado" class="form-select"><option value="0">Todos los estados</option>
            <?php foreach ($estados as $s): ?><option value="<?= $s['id_estado_habitacion'] ?>" <?= $fEstado == $s['id_estado_habitacion'] ? 'selected' : '' ?>><?= e($s['nombre_estado']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-md-2"><button class="btn btn-outline-primary w-100"><i class="fa fa-filter"></i> Filtrar</button></div>
</form>
<div class="card mb-4">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>N°</th><th>Descripción</th><th>Tipo</th><th>Tarifa</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($habitaciones as $h): ?>
                <tr>
                    <td class="fw-bold"><?= e($h['numero_habitacion']) ?></td>
                    <td><?= e($h['descripcion']) ?></td>
                    <td><?= e($h['nom_tipo']) ?></td>
                    <td><?= soles($h['precio_noche']) ?></td>
                    <td><span class="badge bg-<?= $colores[$h['fk_id_estado_habitacion']] ?? 'dark' ?>"><?= e($h['nombre_estado']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="habitaciones.php?accion=editar&id=<?= $h['id_habitacion'] ?>" class="btn btn-sm btn-outline-secondary" title="Editar"><i class="fa fa-pen"></i></a>
                        <form method="post" class="d-inline" data-confirmar="¿Eliminar la habitación <?= e($h['numero_habitacion']) ?>?">
                            <?= campo_csrf() ?><input type="hidden" name="op" value="eliminar"><input type="hidden" name="id" value="<?= $h['id_habitacion'] ?>">
                            <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$habitaciones): ?><tr><td colspan="6" class="text-center text-muted py-4">No se encontraron habitaciones.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php if ($totalPaginas > 1): ?>
<nav><ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <li class="page-item <?= $i === $pagina ? 'active' : '' ?>"><a class="page-link" href="?<?= e(http_build_query(['q' => $busqueda, 'tipo' => $fTipo, 'estado' => $fEstado, 'pagina' => $i])) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php if (esAdmin()): ?>
<div class="card">
    <div class="card-header bg-white fw-semibold">Tarifas por tipo (por noche)</div>
    <div class="card-body">
        <form method="post" class="row g-2 align-items-end">
            <?= campo_csrf() ?><input type="hidden" name="op" value="precio">
            <?php foreach ($tipos as $t): ?>
                <div class="col-6 col-md-2"><label class="form-label small"><?= e($t['nom_tipo']) ?></label>
                    <input type="number" step="0.01" min="0" name="precio[<?= $t['id_tipo'] ?>]" value="<?= e($t['precio_noche']) ?>" class="form-control"></div>
            <?php endforeach; ?>
            <div class="col-12 col-md-2"><button class="btn btn-outline-primary w-100">Guardar tarifas</button></div>
        </form>
    </div>
</div>
<?php endif; ?>
