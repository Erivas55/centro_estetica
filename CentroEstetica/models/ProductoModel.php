<?php

class ProductoModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    public function getProductos(): array {
        $sql = "SELECT * FROM productos ORDER BY nombre ASC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error en la consulta: " . $this->conexion->error);
        $productos = [];
        while ($fila = $resultado->fetch_assoc()) $productos[] = $fila;
        return $productos;
    }

    public function getProducto(int $id): ?array {
        $sql = "SELECT * FROM productos WHERE id_producto = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    public function buscarProducto(string $termino): array {
        $sql = "SELECT * FROM productos WHERE nombre LIKE ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return [];
        $like = '%' . $termino . '%';
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $productos = [];
        while ($fila = $resultado->fetch_assoc()) $productos[] = $fila;
        return $productos;
    }

    public function crearProducto(array $datos, int $id_usuario): bool {
        $sql = "INSERT INTO productos (nombre, precio, stock, estado, id_usuario) VALUES (?, ?, ?, 1, ?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("sdii", $datos['nombre'], $datos['precio'], $datos['stock'], $id_usuario);
        return $stmt->execute();
    }

    public function actualizarProducto(array $datos): bool {
        $sql = "UPDATE productos SET nombre = ?, precio = ?, stock = ? WHERE id_producto = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("sdii", $datos['nombre'], $datos['precio'], $datos['stock'], $datos['id_producto']);
        return $stmt->execute();
    }

    public function toggleEstado(int $id): bool {
        $sql = "UPDATE productos SET estado = IF(estado = 1, 0, 1) WHERE id_producto = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
