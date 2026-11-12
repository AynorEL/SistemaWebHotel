<?php
class Habitacion
{
    public const DISPONIBLE = 1;
    public const OCUPADA = 2;
    public const MANTENIMIENTO = 3;

    public function __construct(private mysqli $db) {}

    /** Lista con búsqueda, filtros y paginación. Devuelve [filas, total]. */
    public function listar(string $busqueda = '', int $tipo = 0, int $estado = 0, int $pagina = 1, int $porPagina = 10): array
    {
        $where = ' WHERE (CAST(h.numero_habitacion AS CHAR) LIKE ? OR h.descripcion LIKE ?)';
        $tipos = 'ss';
        $like = '%' . $busqueda . '%';
        $params = [$like, $like];
        if ($tipo > 0) { $where .= ' AND h.fk_id_tipo = ?'; $tipos .= 'i'; $params[] = $tipo; }
        if ($estado > 0) { $where .= ' AND h.fk_id_estado_habitacion = ?'; $tipos .= 'i'; $params[] = $estado; }

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM habitaciones h' . $where);
        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_row()[0];

        $offset = max(0, ($pagina - 1) * $porPagina);
        $sql = "SELECT h.*, t.nom_tipo, t.precio_noche, e.nombre_estado
                FROM habitaciones h
                JOIN tipo_habitacion t ON t.id_tipo = h.fk_id_tipo
                JOIN estado_habitacion e ON e.id_estado_habitacion = h.fk_id_estado_habitacion"
              . $where . " ORDER BY h.numero_habitacion LIMIT $porPagina OFFSET $offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        return [$stmt->get_result()->fetch_all(MYSQLI_ASSOC), $total];
    }

    public function todas(): array
    {
        return $this->listar('', 0, 0, 1, 1000)[0];
    }

    public function obtener(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT h.*, t.precio_noche FROM habitaciones h JOIN tipo_habitacion t ON t.id_tipo = h.fk_id_tipo WHERE id_habitacion = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function tipos(): array
    {
        return $this->db->query('SELECT * FROM tipo_habitacion ORDER BY id_tipo')->fetch_all(MYSQLI_ASSOC);
    }

    public function estados(): array
    {
        return $this->db->query('SELECT * FROM estado_habitacion ORDER BY id_estado_habitacion')->fetch_all(MYSQLI_ASSOC);
    }

    public function numeroExiste(int $numero, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM habitaciones WHERE numero_habitacion = ? AND id_habitacion <> ?');
        $stmt->bind_param('ii', $numero, $excluirId);
        $stmt->execute();
        return (bool) $stmt->get_result()->fetch_row();
    }

    public function guardar(?int $id, int $numero, string $descripcion, int $tipo, int $estado): void
    {
        if ($id) {
            $stmt = $this->db->prepare('UPDATE habitaciones SET numero_habitacion = ?, descripcion = ?, fk_id_tipo = ?, fk_id_estado_habitacion = ? WHERE id_habitacion = ?');
            $stmt->bind_param('isiii', $numero, $descripcion, $tipo, $estado, $id);
        } else {
            $stmt = $this->db->prepare('INSERT INTO habitaciones (numero_habitacion, descripcion, fk_id_tipo, fk_id_estado_habitacion) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('isii', $numero, $descripcion, $tipo, $estado);
        }
        $stmt->execute();
    }

    public function cambiarEstado(int $id, int $estado): void
    {
        $stmt = $this->db->prepare('UPDATE habitaciones SET fk_id_estado_habitacion = ? WHERE id_habitacion = ?');
        $stmt->bind_param('ii', $estado, $id);
        $stmt->execute();
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM reservas WHERE fk_id_habitacion = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->get_result()->fetch_row()[0] > 0) {
            return false;
        }
        $stmt = $this->db->prepare('DELETE FROM habitaciones WHERE id_habitacion = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return true;
    }

    public function actualizarPrecioTipo(int $idTipo, float $precio): void
    {
        $stmt = $this->db->prepare('UPDATE tipo_habitacion SET precio_noche = ? WHERE id_tipo = ?');
        $stmt->bind_param('di', $precio, $idTipo);
        $stmt->execute();
    }
}
