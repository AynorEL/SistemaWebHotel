<?php
class Reserva
{
    public const CONFIRMADA = 1;
    public const EN_CURSO = 2;
    public const FINALIZADA = 3;
    public const CANCELADA = 4;

    public function __construct(private mysqli $db) {}

    private const BASE = "SELECT r.*, er.nombre AS estado,
            CONCAT_WS(' ', p.nombres, p.apellidos) AS cliente, p.dni,
            h.numero_habitacion, t.nom_tipo, u.usuario,
            COALESCE((SELECT SUM(dp.monto) FROM detalle_pago dp WHERE dp.fk_id_reserva = r.id_reserva), 0) AS pagado
        FROM reservas r
        JOIN clientes c ON c.id_cliente = r.fk_id_cliente
        JOIN personas p ON p.dni = c.fk_dni
        JOIN habitaciones h ON h.id_habitacion = r.fk_id_habitacion
        JOIN tipo_habitacion t ON t.id_tipo = h.fk_id_tipo
        JOIN usuarios u ON u.id_usuario = r.fk_id_usuario
        JOIN estados_reserva er ON er.id_estado_reserva = r.fk_id_estados_reserva";

    public function listar(int $estado = 0, string $busqueda = ''): array
    {
        $like = '%' . $busqueda . '%';
        $sql = self::BASE . " WHERE (? = 0 OR r.fk_id_estados_reserva = ?)
                AND (p.dni LIKE ? OR CONCAT(p.nombres, ' ', p.apellidos) LIKE ? OR CAST(h.numero_habitacion AS CHAR) LIKE ?)
                ORDER BY r.fecha_inicio DESC, r.id_reserva DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iisss', $estado, $estado, $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtener(int $id): ?array
    {
        $stmt = $this->db->prepare(self::BASE . ' WHERE r.id_reserva = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function estados(): array
    {
        return $this->db->query('SELECT * FROM estados_reserva ORDER BY id_estado_reserva')->fetch_all(MYSQLI_ASSOC);
    }

    /** ¿La habitación ya está reservada (no cancelada/finalizada) en ese rango? */
    public function hayCruce(int $habitacion, string $inicio, string $salida, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM reservas
             WHERE fk_id_habitacion = ? AND id_reserva <> ?
               AND fk_id_estados_reserva IN (1, 2)
               AND fecha_inicio < ? AND fecha_salida > ?'
        );
        $stmt->bind_param('iiss', $habitacion, $excluirId, $salida, $inicio);
        $stmt->execute();
        return (bool) $stmt->get_result()->fetch_row();
    }

    public static function noches(string $inicio, string $salida): int
    {
        return (int) (new DateTime($inicio))->diff(new DateTime($salida))->format('%r%a');
    }

    public function guardar(?int $id, int $cliente, int $usuario, int $habitacion, float $precio, string $inicio, string $salida): int
    {
        if ($id) {
            $stmt = $this->db->prepare('UPDATE reservas SET fk_id_cliente = ?, fk_id_habitacion = ?, precio = ?, fecha_inicio = ?, fecha_salida = ? WHERE id_reserva = ?');
            $stmt->bind_param('iidssi', $cliente, $habitacion, $precio, $inicio, $salida, $id);
            $stmt->execute();
            return $id;
        }
        $stmt = $this->db->prepare('INSERT INTO reservas (fk_id_cliente, fk_id_usuario, fk_id_habitacion, precio, fecha_inicio, fecha_salida, fk_id_estados_reserva) VALUES (?, ?, ?, ?, ?, ?, 1)');
        $stmt->bind_param('iiidss', $cliente, $usuario, $habitacion, $precio, $inicio, $salida);
        $stmt->execute();
        return $this->db->insert_id;
    }

    /** Cambia el estado y sincroniza el estado de la habitación. */
    public function cambiarEstado(int $id, int $estado): void
    {
        $reserva = $this->obtener($id);
        if (!$reserva) return;
        $this->db->begin_transaction();
        $stmt = $this->db->prepare('UPDATE reservas SET fk_id_estados_reserva = ? WHERE id_reserva = ?');
        $stmt->bind_param('ii', $estado, $id);
        $stmt->execute();
        $habitaciones = new Habitacion($this->db);
        if ($estado === self::EN_CURSO) {
            $habitaciones->cambiarEstado((int) $reserva['fk_id_habitacion'], Habitacion::OCUPADA);
        } elseif ((int) $reserva['fk_id_estados_reserva'] === self::EN_CURSO) {
            $habitaciones->cambiarEstado((int) $reserva['fk_id_habitacion'], Habitacion::DISPONIBLE);
        }
        $this->db->commit();
    }

    public function resumen(): array
    {
        $q = fn(string $sql) => $this->db->query($sql)->fetch_row()[0] ?? 0;
        return [
            'ocupadas' => (int) $q('SELECT COUNT(*) FROM habitaciones WHERE fk_id_estado_habitacion = 2'),
            'disponibles' => (int) $q('SELECT COUNT(*) FROM habitaciones WHERE fk_id_estado_habitacion = 1'),
            'total_habitaciones' => (int) $q('SELECT COUNT(*) FROM habitaciones'),
            'ingresos_hoy' => (float) $q('SELECT COALESCE(SUM(monto),0) FROM detalle_pago WHERE DATE(fecha_pago) = CURDATE()'),
            'ingresos_mes' => (float) $q("SELECT COALESCE(SUM(monto),0) FROM detalle_pago WHERE DATE_FORMAT(fecha_pago,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')"),
            'pendientes' => (int) $q('SELECT COUNT(*) FROM reservas WHERE fk_id_estados_reserva = 1 AND fecha_salida >= CURDATE()'),
            'llegadas_hoy' => (int) $q('SELECT COUNT(*) FROM reservas WHERE fk_id_estados_reserva = 1 AND fecha_inicio = CURDATE()'),
            'salidas_hoy' => (int) $q('SELECT COUNT(*) FROM reservas WHERE fk_id_estados_reserva = 2 AND fecha_salida = CURDATE()'),
        ];
    }
}
