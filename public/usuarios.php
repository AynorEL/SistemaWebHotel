<?php
require __DIR__ . '/../app/nucleo.php';
requiereAdmin();
$modelo = new Usuario($conn);
$accion = $_GET['accion'] ?? '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('op') === 'estado') {
        $id = (int) post('id');
        if ($id === usuarioActual()['id']) {
            flash('warning', 'No puedes desactivar tu propia cuenta.');
        } else {
            $modelo->cambiarEstado($id);
            flash('success', 'Estado del usuario actualizado.');
        }
        redirigir('usuarios.php');
    }
    $id = (int) post('id');
    $persona = Persona::desdePost();
    $usuario = post('usuario');
    $password = $_POST['password'] ?? '';
    $rol = (int) post('rol');
    $errores = Persona::validar($persona);
    if (!preg_match('/^[a-zA-Z0-9_.]{3,20}$/', $usuario)) $errores[] = 'El usuario debe tener 3–20 letras, números, punto o guion bajo.';
    if (!$id && strlen($password) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    if ($id && $password !== '' && strlen($password) < 8) $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
    if (!in_array($rol, [1, 2], true)) $errores[] = 'Selecciona un rol.';
    if (!$errores && $modelo->existeUsuario($usuario, $id)) $errores[] = 'Ese nombre de usuario ya existe.';
    if (!$errores) {
        try {
            if ($id) {
                $actual = $modelo->obtener($id);
                $persona['dni'] = $actual['dni']; // el DNI de un usuario no se cambia
                $modelo->actualizar($id, $persona, $usuario, $password, $rol);
                flash('success', 'Usuario actualizado.');
            } else {
                $modelo->crear($persona, $usuario, $password, $rol);
                flash('success', 'Usuario creado.');
            }
            redirigir('usuarios.php');
        } catch (mysqli_sql_exception $ex) {
            $errores[] = 'No se pudo guardar: el DNI ya pertenece a otro usuario.';
        }
    }
    $accion = $id ? 'editar' : 'nuevo';
    $form = $persona + ['id' => $id, 'usuario' => $usuario, 'fk_idrol' => $rol];
}

$paginaActiva = 'usuarios';
if ($accion === 'nuevo' || $accion === 'editar') {
    if (!isset($form) && $accion === 'editar') {
        $u = $modelo->obtener((int) ($_GET['id'] ?? 0));
        if (!$u) { flash('danger', 'Usuario no encontrado.'); redirigir('usuarios.php'); }
        $form = $u + ['id' => $u['id_usuario']];
    }
    $form ??= ['fk_idrol' => 2];
    $roles = $modelo->roles();
    $tituloPagina = $accion === 'editar' ? 'Editar usuario' : 'Nuevo usuario';
    $accionFormulario = 'usuarios.php';
    $urlCancelar = 'usuarios.php';
    ob_start(); ?>
    <div class="row g-3 mt-1 border-top pt-3">
        <div class="col-sm-4"><label class="form-label">Usuario</label><input name="usuario" class="form-control" required maxlength="20" value="<?= e($form['usuario'] ?? '') ?>"></div>
        <div class="col-sm-4"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" minlength="8" <?= $accion === 'nuevo' ? 'required' : 'placeholder="Dejar vacío para no cambiar"' ?>></div>
        <div class="col-sm-4"><label class="form-label">Rol</label><select name="rol" class="form-select">
            <?php foreach ($roles as $r): ?><option value="<?= $r['id_rol'] ?>" <?= ($form['fk_idrol'] ?? 0) == $r['id_rol'] ? 'selected' : '' ?>><?= e($r['cargo']) ?></option><?php endforeach; ?></select></div>
    </div>
    <?php $camposExtraFin = ob_get_clean();
    require __DIR__ . '/../app/vistas/layouts/encabezado.php';
    if ($accion === 'editar') echo '<p class="text-muted small">El DNI de un usuario no se puede modificar.</p>';
    require __DIR__ . '/../app/vistas/clientes/formulario.php';
    require __DIR__ . '/../app/vistas/layouts/pie.php';
    exit;
}

$usuarios = $modelo->listar();
$tituloPagina = 'Usuarios';
$accionesCabecera = '<a href="usuarios.php?accion=nuevo" class="btn btn-primary"><i class="fa fa-user-plus"></i> Nuevo usuario</a>';
require __DIR__ . '/../app/vistas/layouts/encabezado.php';
?>
<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Usuario</th><th>Nombre</th><th>DNI</th><th>Rol</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td>@<?= e($u['usuario']) ?></td>
                <td><?= e($u['nombres'] . ' ' . $u['apellidos']) ?><div class="small text-muted"><?= e($u['correo']) ?></div></td>
                <td><?= e($u['dni']) ?></td>
                <td><?= e($u['cargo']) ?></td>
                <td><span class="badge bg-<?= $u['fk_id_estado'] == 1 ? 'success' : 'secondary' ?>"><?= e($u['nom_estado']) ?></span></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-secondary" href="usuarios.php?accion=editar&id=<?= $u['id_usuario'] ?>"><i class="fa fa-pen"></i></a>
                    <form method="post" class="d-inline"><?= campo_csrf() ?><input type="hidden" name="op" value="estado"><input type="hidden" name="id" value="<?= $u['id_usuario'] ?>">
                        <button class="btn btn-sm btn-outline-<?= $u['fk_id_estado'] == 1 ? 'warning' : 'success' ?>"><?= $u['fk_id_estado'] == 1 ? 'Desactivar' : 'Activar' ?></button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div></div>
<?php require __DIR__ . '/../app/vistas/layouts/pie.php'; ?>
