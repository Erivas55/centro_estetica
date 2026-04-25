<?php

require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class ProductosController {
    private $modelo;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new ProductoModel($conexion);
    }

    public function index(): void {
        $productos = $this->modelo->getProductos();
        include __DIR__ . '/../view/productos/index.php';
    }

    public function new(): void {
        include __DIR__ . '/../view/productos/new.php';
    }

    public function search(): void {
        $termino = trim($_POST['termino'] ?? '');
        if ($termino === '') { header("Location: index.php?action=productos"); exit(); }
        $productos = $this->modelo->buscarProducto($termino);
        include __DIR__ . '/../view/productos/index.php';
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $producto = $this->modelo->getProducto($id);
        if (!$producto) { header("Location: index.php?action=productos"); exit(); }
        include __DIR__ . '/../view/productos/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=productos"); exit(); }
        $ok = $this->modelo->crearProducto($_POST, $_SESSION['usuario']['id']);
        header($ok ? "Location: index.php?action=productos" : "Location: index.php?action=producto_new&error=1");
        exit();
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=productos"); exit(); }
        $ok = $this->modelo->actualizarProducto($_POST);
        header($ok ? "Location: index.php?action=productos" : "Location: index.php?action=producto_edit&id=" . (int)$_POST['id_producto'] . "&error=1");
        exit();
    }

    public function toggle(): void {
        $id = (int)($_POST['id_producto'] ?? 0);
        $this->modelo->toggleEstado($id);
        header("Location: index.php?action=productos");
        exit();
    }
}
