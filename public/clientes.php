<?php
require __DIR__ . '/../app/nucleo.php';
requiereLogin();
$modelo = new Cliente($conn);
$accion = $_GET['accion'] ?? '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('op') === 'eliminar') {
        $ok = $modelo->eliminar((int) post('id'));
        flash($ok ? 'success' : 'warning', $ok ? 'Cliente eliminado.' : 'No se puede eliminar: el cliente tiene reservas.');
        redirigir('clientes.php');
    }
    $id = (int) post('id');
    $persona = Persona::desdePost();
    $errores = Persona::validar($persona);
    if (!$errores && $modelo->existeDni($persona['dni'], $id)) $errores[] = 'Ya existe un cliente con ese DNI.';
    if (!$errores) {
        if ($id) {
            $modelo->actualizar($id, $persona);
            flash('success', 'Cliente actualizado.');
        } else {
            $id = $modelo->crear($persona);
            flash('success', 'Cliente registrado.');
            if (($_GET['volver'] ?? '') === 'reserva') redirigir('reservas.php?accion=nueva&cliente=' . $id);
        }
        redirigir('clientes.php');
    }
    $accion = $id ? 'editar' : 'nuevo';
    $form = $persona + ['id' => $id];
}

$paginaActiva = 'clientes';
if ($accion === 'nuevo' || $accion === 'editar') {
    if (!isset($form) && $accion === 'editar') {
        $c = $modelo->obtener((int) ($_GET['id'] ?? 0));
        if (!$c) { flash('danger', 'Cliente no encontrado.'); redirigir('clientes.php'); }
        $form = $c + ['id' => $c['id_cliente']];
    }
    $form ??= [];
    $tituloPagina = $accion === 'editar' ? 'Editar cliente' : 'Nuevo cliente';
    $accionFormulario = 'clientes.php' . (isset($_GET['volver']) ? '?volver=' . urlencode($_GET['volver']) : '');
    $urlCancelar = 'clientes.php';
    require __DIR__ . '/../app/vistas/layouts/encabezado.php';
    require __DIR__ . '/../app/vistas/clientes/formulario.php';
    require __DIR__ . '/../app/vistas/layouts/pie.php';
    exit;
}

$busqueda = trim($_GET['q'] ?? '');
$clientes = $modelo->listar($busqueda);
$tituloPagina = 'Clientes';
$accionesCabecera = '<a href="clientes.php?accion=nuevo" class="btn btn-primary"><i class="fa fa-user-plus"></i> Nuevo cliente</a>';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
?>
<form class="mb-3" method="get"><div class="input-group">
    <input name="q" value="<?= e($busqueda) ?>" class="form-control" placeholder="Buscar por DNI o nombre">
    <button class="btn btn-outline-primary"><i class="fa fa-search"></i></button>
</div></form>
<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>DNI</th><th>Nombre</th><th>Celular</th><th>Correo</th><th>Reservas</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= e($c['dni']) ?></td>
                <td><?= e($c['nombres'] . ' ' . $c['apellidos']) ?></td>
                <td><?= e($c['celular']) ?></td>
                <td class="small"><?= e($c['correo']) ?></td>
                <td><?= (int) $c['reservas'] ?></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="reservas.php?accion=nueva&cliente=<?= $c['id_cliente'] ?>" title="Reservar"><i class="fa fa-calendar-plus"></i></a>
                    <a class="btn btn-sm btn-outline-secondary" href="clientes.php?accion=editar&id=<?= $c['id_cliente'] ?>" title="Editar"><i class="fa fa-pen"></i></a>
                    <form method="post" class="d-inline" data-confirmar="¿Eliminar este cliente?">
                        <?= campo_csrf() ?><input type="hidden" name="op" value="eliminar"><input type="hidden" name="id" value="<?= $c['id_cliente'] ?>">
                        <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fa fa-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$clientes): ?><tr><td colspan="6" class="text-center text-muted py-4">Sin clientes.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>
<?php require __DIR__ . '/../app/vistas/layouts/pie.php'; ?>
