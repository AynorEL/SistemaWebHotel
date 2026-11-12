<?php
/**
 * Núcleo compartido: sesión, conexión, seguridad y utilidades.
 * Todas las páginas de /public lo incluyen primero.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}
date_default_timezone_set('America/Lima');

require_once __DIR__ . '/../configuracion/base_datos.php';
foreach (glob(__DIR__ . '/modelos/*.php') as $modelo) {
    require_once $modelo;
}

/** Escapa texto para HTML. */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function soles($monto): string
{
    return 'S/ ' . number_format((float) $monto, 2);
}

function redirigir(string $ruta): void
{
    header('Location: ' . $ruta);
    exit;
}

/** Mensajes flash (se muestran una sola vez). */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

function obtenerFlash(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

/** Protección CSRF para formularios POST. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verificar_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('La sesión expiró. Vuelve atrás y recarga la página.');
    }
}

function usuarioActual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function esAdmin(): bool
{
    return (int) (usuarioActual()['rol'] ?? 0) === 1;
}

function requiereLogin(): void
{
    if (!usuarioActual()) {
        redirigir('login.php');
    }
    verificar_csrf();
}

function requiereAdmin(): void
{
    requiereLogin();
    if (!esAdmin()) {
        flash('danger', 'Solo un administrador puede entrar a esa sección.');
        redirigir('dashboard.php');
    }
}

/** Valor de POST recortado. */
function post(string $clave, $defecto = '')
{
    return isset($_POST[$clave]) ? trim((string) $_POST[$clave]) : $defecto;
}
