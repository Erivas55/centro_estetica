<?php

require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/ServicioModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class VentasController {
    private $modelo;
    private $modeloCliente;
    private $modeloProducto;
    private $modeloServicio;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo         = new VentaModel($conexion);
        $this->modeloCliente  = new ClienteModel($conexion);
        $this->modeloProducto = new ProductoModel($conexion);
        $this->modeloServicio = new ServicioModel($conexion);
    }

    // Listado de ventas
    public function index(): void {
        $ventas = $this->modelo->getVentas();
        include __DIR__ . '/../view/ventas/index.php';
    }

    // Formulario nueva venta
    public function new(): void {
        $clientes  = $this->modeloCliente->getClientes();
        $productos = $this->modeloProducto->getProductos();
        $servicios = $this->modeloServicio->getServicios();
        include __DIR__ . '/../view/ventas/new.php';
    }

    // Procesar nueva venta
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=ventas");
            exit();
        }

        $id_cliente = (int)($_POST['id_cliente'] ?? 0);
        $id_usuario = $_SESSION['usuario']['id'];
        $tipos      = $_POST['tipo']     ?? [];
        $items      = $_POST['id_item']  ?? [];
        $cantidades = $_POST['cantidad'] ?? [];
        $precios    = $_POST['precio']   ?? [];

        // Validar que haya al menos un detalle
        if (empty($items) || $id_cliente === 0) {
            header("Location: index.php?action=venta_new&error=datos");
            exit();
        }

        // Armar array de detalles
        $detalles = [];
        foreach ($items as $i => $id_item) {
            if (empty($id_item) || empty($cantidades[$i]) || empty($precios[$i])) continue;
            $detalles[] = [
                'tipo'     => $tipos[$i],
                'id_item'  => $id_item,
                'cantidad' => $cantidades[$i],
                'precio'   => $precios[$i],
            ];
        }

        if (empty($detalles)) {
            header("Location: index.php?action=venta_new&error=datos");
            exit();
        }

        $resultado = $this->modelo->crearVenta($id_cliente, $id_usuario, $detalles);

        if ($resultado === false) {
            header("Location: index.php?action=venta_new&error=stock");
            exit();
        }

        header("Location: index.php?action=venta_detalle&id=" . $resultado);
        exit();
    }

    // Ver detalle de una venta
    public function detalle(): void {
        $id     = (int)($_GET['id'] ?? 0);
        $venta  = $this->modelo->getVenta($id);
        if (!$venta) { header("Location: index.php?action=ventas"); exit(); }
        $detalles = $this->modelo->getDetalles($id);
        include __DIR__ . '/../view/ventas/detalle.php';
    }

    // Anular venta
    public function anular(): void {
        $id = (int)($_POST['id_venta'] ?? 0);
        $this->modelo->anularVenta($id);
        header("Location: index.php?action=ventas");
        exit();
    }
}
