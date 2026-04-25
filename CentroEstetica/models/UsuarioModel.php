<?php

class UsuarioModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    // ── LOGIN ─────────────────────────────────────────────────────────────────
    /**
     * Busca un usuario activo por username O por código.
     * Devuelve el array con todos sus datos, o null si no existe / está inactivo.
     */
    public function getUsuarioParaLogin(string $identificador): ?array {
        $sql = "SELECT * FROM usuarios WHERE (username = ? OR codigo = ?) AND estado = 1 LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("ss", $identificador, $identificador);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    // ── CRUD ──────────────────────────────────────────────────────────────────

    public function getUsuarios(): array {
        $sql = "SELECT * FROM usuarios ORDER BY codigo ASC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error en la consulta: " . $this->conexion->error);
        $usuarios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
        return $usuarios;
    }

    public function getUsuario(string $codigo): ?array {
        $sql = "SELECT * FROM usuarios WHERE codigo = ? AND estado = 1 LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $estado = 1;
        $stmt->bind_param("s", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    public function buscarUsuarioNombre(string $nombre): array {
        $sql = "SELECT * FROM usuarios WHERE nombre LIKE ? AND estado = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return [];
        $estado = 1;
        $likeNombre = '%' . $nombre . '%';
        $stmt->bind_param("si", $likeNombre, $estado);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuarios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
        return $usuarios;
    }

    public function crearUsuario(array $datos): bool {
        $sql = "INSERT INTO usuarios (codigo, nombre, username, clave, estado) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $estado = 1;
        $stmt->bind_param("ssssi", $datos['codigo'], $datos['nombre'], $datos['username'], $datos['clave'], $estado);
        return $stmt->execute();
    }

    public function actualizarUsuario(array $datos): bool {
        if (!empty($datos['clave'])) {
            $sql = "UPDATE usuarios SET codigo = ?, nombre = ?, username = ?, clave = ?, estado = ? WHERE codigo = ?";
            $stmt = $this->conexion->prepare($sql);
            if (!$stmt) return false;
            $stmt->bind_param("ssssis", $datos['codigo'], $datos['nombre'], $datos['username'], $datos['clave'], $datos['estado'], $datos['codigo_original']);
        } else {
            $sql = "UPDATE usuarios SET codigo = ?, nombre = ?, username = ?, estado = ? WHERE codigo = ?";
            $stmt = $this->conexion->prepare($sql);
            if (!$stmt) return false;
            $stmt->bind_param("sssis", $datos['codigo'], $datos['nombre'], $datos['username'], $datos['estado'], $datos['codigo_original']);
        }
        return $stmt->execute();
    }

    public function eliminarUsuario(string $codigo): bool {
        $sql = "DELETE FROM usuarios WHERE codigo = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("s", $codigo);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }
}
