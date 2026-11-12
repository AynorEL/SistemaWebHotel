<?php
/**
 * Registro de pagos del hotel. IMPORTANTE: este sistema solo REGISTRA pagos
 * recibidos en recepción; no se conecta a ninguna pasarela ni realiza cobros.
 */
class Pago
{
    public function __construct(private mysqli $db) {}

    public function listar(): array
    {
        return $this->db->query(
            "SELECT dp.*, tp.nombre_tipo, r.id_reserva, h.numero_habitacion,
                    CONCAT_WS(' ', p.nombres, p.apellidos) AS cliente
             FROM detalle_pago dp
             JOIN tipos_pago tp ON tp.id_tipo_pago = dp.fk_id_tipo_pago
             JOIN reservas r ON r.id_reserva = dp.fk_id_reserva
             JOIN habitaciones h ON h.id_habitacion = r.fk_id_habitacion
             JOIN clientes c ON c.id_cliente = r.fk_id_cliente
             JOIN personas p ON p.dni = c.fk_dni
             ORDER BY dp.fecha_pago DESC"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function deReserva(int $idReserva): array
    {
        $stmt = $this->db->prepare('SELECT dp.*, tp.nombre_tipo FROM detalle_pago dp JOIN tipos_pago tp ON tp.id_tipo_pago = dp.fk_id_tipo_pago WHERE fk_id_reserva = ? ORDER BY fecha_pago');
        $stmt->bind_param('i', $idReserva);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function tipos(): array
    {
        return $this->db->query('SELECT * FROM tipos_pago ORDER BY id_tipo_pago')->fetch_all(MYSQLI_ASSOC);
    }

    public function registrar(int $idReserva, int $tipo, float $monto, string $referencia): void
    {
        $stmt = $this->db->prepare('INSERT INTO detalle_pago (fk_id_reserva, fk_id_tipo_pago, fecha_pago, monto, referencia) VALUES (?, ?, NOW(), ?, ?)');
        $stmt->bind_param('iids', $idReserva, $tipo, $monto, $referencia);
        $stmt->execute();
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM detalle_pago WHERE id_pago = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}
