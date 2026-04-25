<?php

class EspecialistaModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    public function getEspecialistas(): array {
        $sql = "SELECT * FROM especialistas ORDER BY nombre ASC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error: " . $this->conexion->error);
        $especialistas = [];
        while ($fila = $resultado->fetch_assoc()) $especialistas[] = $fila;
        return $especialistas;
    }

    public function getEspecialistasActivos(): array {
        $sql = "SELECT * FROM especialistas WHERE estado = 1 ORDER BY nombre ASC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) return [];
        $especialistas = [];
        while ($fila = $resultado->fetch_assoc()) $especialistas[] = $fila;
        return $especialistas;
    }

    public function getEspecialista(int $id): ?array {
        $sql = "SELECT * FROM especialistas WHERE id_especialista = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    public function buscarEspecialista(string $termino): array {
        $sql = "SELECT * FROM especialistas WHERE nombre LIKE ? OR especialidad LIKE ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return [];
        $like = '%' . $termino . '%';
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $especialistas = [];
        while ($fila = $resultado->fetch_assoc()) $especialistas[] = $fila;
        return $especialistas;
    }

    public function crearEspecialista(array $datos, int $id_usuario): bool {
        $sql = "INSERT INTO especialistas (nombre, especialidad, telefono, estado, id_usuario) VALUES (?, ?, ?, 1, ?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("sssi", $datos['nombre'], $datos['especialidad'], $datos['telefono'], $id_usuario);
        return $stmt->execute();
    }

    public function actualizarEspecialista(array $datos): bool {
        $sql = "UPDATE especialistas SET nombre = ?, especialidad = ?, telefono = ? WHERE id_especialista = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("sssi", $datos['nombre'], $datos['especialidad'], $datos['telefono'], $datos['id_especialista']);
        return $stmt->execute();
    }

    public function toggleEstado(int $id): bool {
        $sql = "UPDATE especialistas SET estado = IF(estado = 1, 0, 1) WHERE id_especialista = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
