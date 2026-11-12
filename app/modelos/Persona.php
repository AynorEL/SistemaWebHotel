<?php
/** Datos personales compartidos por usuarios y clientes. */
class Persona
{
    public static function validar(array $p): array
    {
        $errores = [];
        if (!preg_match('/^\d{8,9}$/', $p['dni'] ?? '')) $errores[] = 'El DNI debe tener 8 o 9 dígitos.';
        if (($p['nombres'] ?? '') === '') $errores[] = 'Ingresa los nombres.';
        if (($p['apellidos'] ?? '') === '') $errores[] = 'Ingresa los apellidos.';
        if (($p['celular'] ?? '') !== '' && !preg_match('/^\d{9}$/', $p['celular'])) $errores[] = 'El celular debe tener 9 dígitos.';
        if (($p['correo'] ?? '') !== '' && !filter_var($p['correo'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
        return $errores;
    }

    public static function desdePost(): array
    {
        return [
            'dni' => post('dni'),
            'nombres' => post('nombres'),
            'apellidos' => post('apellidos'),
            'direccion' => post('direccion'),
            'celular' => post('celular'),
            'correo' => post('correo'),
        ];
    }

    /** Inserta o actualiza la persona por DNI. */
    public static function guardar(mysqli $db, array $p): void
    {
        $stmt = $db->prepare(
            'INSERT INTO personas (dni, nombres, apellidos, direccion, celular, correo) VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE nombres = VALUES(nombres), apellidos = VALUES(apellidos),
             direccion = VALUES(direccion), celular = VALUES(celular), correo = VALUES(correo)'
        );
        $stmt->bind_param('ssssss', $p['dni'], $p['nombres'], $p['apellidos'], $p['direccion'], $p['celular'], $p['correo']);
        $stmt->execute();
    }
}
