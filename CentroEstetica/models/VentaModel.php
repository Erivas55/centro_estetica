<?php

class VentaModel {
    private $conexion;

    public function __construct($p_conexion) {
        $this->conexion = $p_conexion;
    }

    // ── Listado de ventas con nombre del cliente ───────────────────────────────
    public function getVentas(): array {
        $sql = "SELECT v.*, CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre
                FROM ventas v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                ORDER BY v.fecha DESC";
        $resultado = $this->conexion->query($sql);
        if (!$resultado) die("Error: " . $this->conexion->error);
        $ventas = [];
        while ($fila = $resultado->fetch_assoc()) $ventas[] = $fila;
        return $ventas;
    }

    // ── Una venta con su cliente ───────────────────────────────────────────────
    public function getVenta(int $id): ?array {
        $sql = "SELECT v.*, CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre
                FROM ventas v
                JOIN clientes c ON v.id_cliente = c.id_cliente
                WHERE v.id_venta = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows === 0) return null;
        return $resultado->fetch_assoc();
    }

    // ── Detalles de una venta ──────────────────────────────────────────────────
    public function getDetalles(int $id_venta): array {
        $sql = "SELECT dv.*,
                    COALESCE(p.nombre, s.nombre) AS item_nombre,
                    CASE WHEN dv.id_producto IS NOT NULL THEN 'Producto' ELSE 'Servicio' END AS tipo
                FROM detalle_ventas dv
                LEFT JOIN productos p ON dv.id_producto = p.id_producto
                LEFT JOIN servicios s ON dv.id_servicio = s.id_servicio
                WHERE dv.id_venta = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return [];
        $stmt->bind_param("i", $id_venta);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $detalles = [];
        while ($fila = $resultado->fetch_assoc()) $detalles[] = $fila;
        return $detalles;
    }

    // ── Insertar venta + detalles (transacción) ────────────────────────────────
    public function crearVenta(int $id_cliente, int $id_usuario, array $detalles): bool|int {
        $this->conexion->begin_transaction();

        try {
            // 1. Insertar cabecera de venta con total 0 (se actualiza al final)
            $sql = "INSERT INTO ventas (fecha, id_cliente, total, estado, id_usuario) VALUES (CURDATE(), ?, 0, 1, ?)";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("ii", $id_cliente, $id_usuario);
            $stmt->execute();
            $id_venta = $this->conexion->insert_id;

            $total = 0;

            foreach ($detalles as $d) {
                $tipo      = $d['tipo'];        // 'producto' o 'servicio'
                $id_item   = (int)$d['id_item'];
                $cantidad  = (int)$d['cantidad'];
                $precio    = (float)$d['precio'];
                $subtotal  = $cantidad * $precio;
                $total    += $subtotal;

                $id_producto = $tipo === 'producto' ? $id_item : null;
                $id_servicio = $tipo === 'servicio' ? $id_item : null;

                // 2. Insertar detalle
                $sql2 = "INSERT INTO detalle_ventas (id_venta, id_producto, id_servicio, cantidad, precio, subtotal)
                         VALUES (?, ?, ?, ?, ?, ?)";
                $stmt2 = $this->conexion->prepare($sql2);
                $stmt2->bind_param("iiiddd", $id_venta, $id_producto, $id_servicio, $cantidad, $precio, $subtotal);
                $stmt2->execute();

                // 3. Descontar stock si es producto
                if ($tipo === 'producto') {
                    $sqlStock = "UPDATE productos SET stock = stock - ? WHERE id_producto = ? AND stock >= ?";
                    $stmtStock = $this->conexion->prepare($sqlStock);
                    $stmtStock->bind_param("iii", $cantidad, $id_producto, $cantidad);
                    $stmtStock->execute();

                    // Si no se actualizó ninguna fila, no había stock suficiente
                    if ($stmtStock->affected_rows === 0) {
                        throw new Exception("Stock insuficiente para el producto ID $id_producto");
                    }
                }
            }

            // 4. Actualizar total en la venta
            $sqlTotal = "UPDATE ventas SET total = ? WHERE id_venta = ?";
            $stmtTotal = $this->conexion->prepare($sqlTotal);
            $stmtTotal->bind_param("di", $total, $id_venta);
            $stmtTotal->execute();

            $this->conexion->commit();
            return $id_venta;

        } catch (Exception $e) {
            $this->conexion->rollback();
            return false;
        }
    }

    // ── Anular venta (estado = 0) y devolver stock ─────────────────────────────
    public function anularVenta(int $id_venta): bool {
        $this->conexion->begin_transaction();
        try {
            // Devolver stock de productos
            $detalles = $this->getDetalles($id_venta);
            foreach ($detalles as $d) {
                if ($d['id_producto']) {
                    $sql = "UPDATE productos SET stock = stock + ? WHERE id_producto = ?";
                    $stmt = $this->conexion->prepare($sql);
                    $stmt->bind_param("ii", $d['cantidad'], $d['id_producto']);
                    $stmt->execute();
                }
            }
            // Marcar venta como anulada
            $sql = "UPDATE ventas SET estado = 0 WHERE id_venta = ?";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bind_param("i", $id_venta);
            $stmt->execute();

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            $this->conexion->rollback();
            return false;
        }
    }
}
