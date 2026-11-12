<?php
class Cliente
{
    public function __construct(private mysqli $db) {}

    public function listar(string $busqueda = ''): array
    {
        $like = '%' . $busqueda . '%';
        $stmt = $this->db->prepare(
            "SELECT c.id_cliente, p.*,
                    (SELECT COUNT(*) FROM reservas r WHERE r.fk_id_cliente = c.id_cliente) AS reservas
             FROM clientes c JOIN personas p ON p.dni = c.fk_dni
             WHERE p.dni LIKE ? OR CONCAT(p.nombres, ' ', p.apellidos) LIKE ?
             ORDER BY p.apellidos, p.nombres"
        );
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtener(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT c.id_cliente, p.* FROM clientes c JOIN personas p ON p.dni = c.fk_dni WHERE c.id_cliente = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function existeDni(string $dni, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM clientes WHERE fk_dni = ? AND id_cliente <> ?');
        $stmt->bind_param('si', $dni, $excluirId);
        $stmt->execute();
        return (bool) $stmt->get_result()->fetch_row();
    }

    public function crear(array $persona): int
    {
        Persona::guardar($this->db, $persona);
        $stmt = $this->db->prepare('INSERT INTO clientes (fk_dni) VALUES (?)');
        $stmt->bind_param('s', $persona['dni']);
        $stmt->execute();
        return $this->db->insert_id;
    }

    public function actualizar(int $id, array $persona): void
    {
        $actual = $this->obtener($id);
        if ($actual && $actual['dni'] !== $persona['dni']) {
            // Cambio de DNI: se actualiza la clave en personas (ON UPDATE CASCADE en clientes)
            $stmt = $this->db->prepare('UPDATE personas SET dni = ? WHERE dni = ?');
            $stmt->bind_param('ss', $persona['dni'], $actual['dni']);
            $stmt->execute();
        }
        Persona::guardar($this->db, $persona);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM reservas WHERE fk_id_cliente = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->get_result()->fetch_row()[0] > 0) {
            return false; // tiene historial de reservas
        }
        $stmt = $this->db->prepare('DELETE FROM clientes WHERE id_cliente = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return true;
    }
}
