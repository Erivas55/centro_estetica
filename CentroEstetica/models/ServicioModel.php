<?php

class ServicioModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    public function getServicios(): array {
        $sql = "SELECT * FROM servicios ORDER BY nombre ASC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error en la consulta: " . $this->conexion->error);
        $servicios = [];
        while ($fila = $resultado->fetch_assoc()) $servicios[] = $fila;
        return $servicios;
    }

    public function getServicio(int $id): ?array {
        $sql = "SELECT * FROM servicios WHERE id_servicio = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    public function buscarServicio(string $termino): array {
        $sql = "SELECT * FROM servicios WHERE nombre LIKE ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return [];
        $like = '%' . $termino . '%';
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $servicios = [];
        while ($fila = $resultado->fetch_assoc()) $servicios[] = $fila;
        return $servicios;
    }

    public function crearServicio(array $datos, int $id_usuario): bool {
        $sql = "INSERT INTO servicios (nombre, descripcion, precio, estado, id_usuario) VALUES (?, ?, ?, 1, ?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ssdi", $datos['nombre'], $datos['descripcion'], $datos['precio'], $id_usuario);
        return $stmt->execute();
    }

    public function actualizarServicio(array $datos): bool {
        $sql = "UPDATE servicios SET nombre = ?, descripcion = ?, precio = ? WHERE id_servicio = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ssdi", $datos['nombre'], $datos['descripcion'], $datos['precio'], $datos['id_servicio']);
        return $stmt->execute();
    }

    public function toggleEstado(int $id): bool {
        $sql = "UPDATE servicios SET estado = IF(estado = 1, 0, 1) WHERE id_servicio = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
