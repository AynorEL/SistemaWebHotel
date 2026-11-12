<?php
class Usuario
{
    public function __construct(private mysqli $db) {}

    /** Devuelve el usuario si las credenciales son correctas. Migra contraseñas MD5 antiguas. */
    public function autenticar(string $usuario, string $password): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT u.id_usuario, u.usuario, u.password, u.fk_idrol, r.cargo,
                    CONCAT_WS(' ', p.nombres, p.apellidos) AS nombre
             FROM usuarios u
             JOIN personas p ON p.dni = u.fk_dni
             JOIN roles r ON r.id_rol = u.fk_idrol
             WHERE u.usuario = ? AND u.fk_id_estado = 1"
        );
        $stmt->bind_param('s', $usuario);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        if (!$fila) {
            return null;
        }
        $valido = password_verify($password, $fila['password']);
        if (!$valido && strlen($fila['password']) === 32 && hash_equals($fila['password'], md5($password))) {
            $valido = true; // contraseña antigua en MD5 -> se actualiza a bcrypt
            $nuevo = password_hash($password, PASSWORD_DEFAULT);
            $up = $this->db->prepare('UPDATE usuarios SET password = ? WHERE id_usuario = ?');
            $up->bind_param('si', $nuevo, $fila['id_usuario']);
            $up->execute();
        }
        if (!$valido) {
            return null;
        }
        return [
            'id' => (int) $fila['id_usuario'],
            'usuario' => $fila['usuario'],
            'nombre' => $fila['nombre'],
            'rol' => (int) $fila['fk_idrol'],
            'cargo' => $fila['cargo'],
        ];
    }

    public function listar(): array
    {
        return $this->db->query(
            "SELECT u.id_usuario, u.usuario, u.fk_id_estado, u.fk_idrol, r.cargo, e.nom_estado,
                    p.dni, p.nombres, p.apellidos, p.celular, p.correo, p.direccion
             FROM usuarios u
             JOIN personas p ON p.dni = u.fk_dni
             JOIN roles r ON r.id_rol = u.fk_idrol
             JOIN estados e ON e.id_estado = u.fk_id_estado
             ORDER BY u.id_usuario"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function obtener(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT u.id_usuario, u.usuario, u.fk_idrol, u.fk_id_estado, p.*
             FROM usuarios u JOIN personas p ON p.dni = u.fk_dni WHERE u.id_usuario = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function roles(): array
    {
        return $this->db->query('SELECT id_rol, cargo FROM roles ORDER BY id_rol')->fetch_all(MYSQLI_ASSOC);
    }

    public function existeUsuario(string $usuario, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM usuarios WHERE usuario = ? AND id_usuario <> ?');
        $stmt->bind_param('si', $usuario, $excluirId);
        $stmt->execute();
        return (bool) $stmt->get_result()->fetch_row();
    }

    public function crear(array $persona, string $usuario, string $password, int $rol): void
    {
        $this->db->begin_transaction();
        try {
            Persona::guardar($this->db, $persona);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare('INSERT INTO usuarios (usuario, password, fk_idrol, fk_dni, fk_id_estado) VALUES (?, ?, ?, ?, 1)');
            $stmt->bind_param('ssis', $usuario, $hash, $rol, $persona['dni']);
            $stmt->execute();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function actualizar(int $id, array $persona, string $usuario, string $password, int $rol): void
    {
        $this->db->begin_transaction();
        try {
            Persona::guardar($this->db, $persona);
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $this->db->prepare('UPDATE usuarios SET usuario = ?, fk_idrol = ?, password = ? WHERE id_usuario = ?');
                $stmt->bind_param('sisi', $usuario, $rol, $hash, $id);
            } else {
                $stmt = $this->db->prepare('UPDATE usuarios SET usuario = ?, fk_idrol = ? WHERE id_usuario = ?');
                $stmt->bind_param('sii', $usuario, $rol, $id);
            }
            $stmt->execute();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function cambiarEstado(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET fk_id_estado = IF(fk_id_estado = 1, 2, 1) WHERE id_usuario = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}
