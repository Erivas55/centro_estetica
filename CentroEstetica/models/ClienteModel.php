<?php

class ClienteModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    // Todos los clientes activos
    public function getClientes(): array {
        $sql = "SELECT * FROM clientes ORDER BY apellido ASC, nombre ASC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error en la consulta: " . $this->conexion->error);
        $clientes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $clientes[] = $fila;
        }
        return $clientes;
    }

    // Un cliente por id
    public function getCliente(int $id): ?array {
        $sql = "SELECT * FROM clientes WHERE id_cliente = ? AND estado = 1 LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $estadp = 1;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    // Buscar por nombre o apellido
    public function buscarCliente(string $termino): array {
        $sql = "SELECT * FROM clientes WHERE (nombre LIKE ? OR apellido LIKE ?) AND estado = 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return [];
        $like = '%' . $termino . '%';
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $clientes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $clientes[] = $fila;
        }
        return $clientes;
    }

    // Crear cliente
    public function crearCliente(array $datos, int $id_usuario): bool {
        $sql = "INSERT INTO clientes (nombre, apellido, telefono, correo, estado, id_usuario) VALUES (?, ?, ?, ?, 1, ?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ssssi", $datos['nombre'], $datos['apellido'], $datos['telefono'], $datos['correo'], $id_usuario);
        return $stmt->execute();
    }

    // Actualizar cliente
    public function actualizarCliente(array $datos): bool {
        $sql = "UPDATE clientes SET nombre = ?, apellido = ?, telefono = ?, correo = ? WHERE id_cliente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("ssssi", $datos['nombre'], $datos['apellido'], $datos['telefono'], $datos['correo'], $datos['id_cliente']);
        return $stmt->execute();
    }

    // Baja lógica
    public function eliminarCliente(int $id): bool {
        $sql = "UPDATE clientes SET estado = IF(estado = 1, 0, 1) WHERE id_cliente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* public function activarCliente(int $id): bool {
        $sql = "UPDATE clientes SET estado = 1 WHERE id_cliente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    */
}
