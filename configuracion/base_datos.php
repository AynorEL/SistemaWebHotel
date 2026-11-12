<?php
/**
 * Conexión a MySQL/MariaDB.
 * Lee variables de entorno (útil en hosting/Docker) y si no existen usa
 * los valores típicos de XAMPP. También acepta configuracion/config.local.php
 * (no se sube a Git) para sobrescribir credenciales.
 */
$config = [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => (int) (getenv('DB_PORT') ?: 3306),
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    'name' => getenv('DB_NAME') ?: 'bdhotel',
];
if (is_file(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['name'], $config['port']);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    error_log('Error de conexión MySQL: ' . $e->getMessage());
    echo '<!doctype html><meta charset="utf-8"><div style="font-family:sans-serif;max-width:560px;margin:60px auto;padding:24px;border:1px solid #f5c2c7;background:#f8d7da;border-radius:8px">'
       . '<h2>No se pudo conectar a la base de datos</h2>'
       . '<p>Verifica que MySQL esté encendido y que exista la base <b>' . htmlspecialchars($config['name']) . '</b>. '
       . 'Importa <code>configuracion/DbHotel.sql</code> y revisa las credenciales en <code>configuracion/base_datos.php</code>.</p></div>';
    exit;
}
