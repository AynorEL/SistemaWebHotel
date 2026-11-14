<?php
/**
 * Solo para la demo pública (Render). PHP lo carga antes de cada página (auto_prepend_file):
 *  - muestra un aviso fijo de que es una demo de portafolio, no un hotel real;
 *  - en el inicio de sesión muestra las cuentas de prueba y pide usar datos inventados;
 *  - pide a los buscadores que no indexen el sitio.
 */
ob_start(function (string $html): string {
    foreach (headers_list() as $cabecera) {
        if (stripos($cabecera, 'content-type:') === 0 && stripos($cabecera, 'text/html') === false) {
            return $html;
        }
    }
    if (stripos($html, '<body') === false) {
        return $html;
    }

    $html = preg_replace('/<head(\s[^>]*)?>/i', '$0<meta name="robots" content="noindex, nofollow">', $html, 1);

    $aviso = '<div id="aviso-demo" role="note" style="position:fixed;left:0;right:0;bottom:0;z-index:2147483000;'
        . 'background:#1e3a8a;color:#fff;font:600 13px/1.45 system-ui,Segoe UI,Arial,sans-serif;text-align:center;'
        . 'padding:8px 14px;box-shadow:0 -2px 8px rgba(0,0,0,.25)">'
        . '⚠️ DEMO de portafolio de Aynor Espinoza · No es un hotel real · No ingreses datos reales · No se cobra dinero · '
        . 'Los datos se borran solos. '
        . '<a href="https://portafolio-five-flame-48.vercel.app" style="color:#facc15;text-decoration:underline">Ver portafolio</a>'
        . '</div><div style="height:56px" aria-hidden="true"></div>';
    $html = preg_replace('/<\/body>/i', $aviso . '</body>', $html, 1);

    if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'login.php') {
        $nota = '<div style="background:#fef3c7;border:1px solid #f59e0b;color:#78350f;border-radius:8px;padding:10px 14px;'
            . 'margin:0 0 16px;font:500 14px/1.5 system-ui,Segoe UI,Arial,sans-serif">'
            . '<strong>Cuentas de prueba:</strong><br>Administrador: <code>admin</code> / <code>Admin123</code><br>'
            . 'Recepción: <code>recepcion</code> / <code>Recepcion123</code><br>'
            . '<small>Si creas clientes o reservas, usa datos inventados.</small></div>';
        $html = preg_replace('/<form\b/i', $nota . '$0', $html, 1);
    }
    return $html;
});
