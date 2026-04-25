<?php

class CitaModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    public function getCitas(): array {
        $sql = "SELECT ci.*,
                    CONCAT(cl.nombre, ' ', cl.apellido) AS cliente_nombre,
                    e.nombre AS especialista_nombre,
                    s.nombre AS servicio_nombre
                FROM citas ci
                JOIN clientes cl      ON ci.id_cliente     = cl.id_cliente
                JOIN especialistas e  ON ci.id_especialista = e.id_especialista
                JOIN servicios s      ON ci.id_servicio     = s.id_servicio
                ORDER BY ci.fecha DESC, ci.hora DESC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error: " . $this->conexion->error);
        $citas = [];
        while ($fila = $resultado->fetch_assoc()) $citas[] = $fila;
        return $citas;
    }

    public function getCita(int $id): ?array {
        $sql = "SELECT ci.*,
                    CONCAT(cl.nombre, ' ', cl.apellido) AS cliente_nombre,
                    e.nombre AS especialista_nombre,
                    s.nombre AS servicio_nombre
                FROM citas ci
                JOIN clientes cl      ON ci.id_cliente     = cl.id_cliente
                JOIN especialistas e  ON ci.id_especialista = e.id_especialista
                JOIN servicios s      ON ci.id_servicio     = s.id_servicio
                WHERE ci.id_cita = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    public function crearCita(array $datos, int $id_usuario): bool {
        $sql = "INSERT INTO citas (fecha, hora, id_cliente, id_especialista, id_servicio, estado, id_usuario)
                VALUES (?, ?, ?, ?, ?, 1, ?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param(
            "ssiiii",
            $datos['fecha'], $datos['hora'],
            $datos['id_cliente'], $datos['id_especialista'],
            $datos['id_servicio'], $id_usuario
        );
        return $stmt->execute();
    }

    public function actualizarCita(array $datos): bool {
        $sql = "UPDATE citas SET fecha = ?, hora = ?, id_cliente = ?, id_especialista = ?, id_servicio = ?
                WHERE id_cita = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param(
            "ssiiiii",
            $datos['fecha'], $datos['hora'],
            $datos['id_cliente'], $datos['id_especialista'],
            $datos['id_servicio'], $datos['id_cita']
        );
        return $stmt->execute();
    }

    public function cancelarCita(int $id): bool {
        $sql = "UPDATE citas SET estado = 0 WHERE id_cita = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function reactivarCita(int $id): bool {
        $sql = "UPDATE citas SET estado = 1 WHERE id_cita = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
