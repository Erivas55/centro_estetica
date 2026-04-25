<?php

require_once __DIR__ . '/../models/ServicioModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class ServiciosController {
    private $modelo;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new ServicioModel($conexion);
    }

    public function index(): void {
        $servicios = $this->modelo->getServicios();
        include __DIR__ . '/../view/servicios/index.php';
    }

    public function new(): void {
        include __DIR__ . '/../view/servicios/new.php';
    }

    public function search(): void {
        $termino = trim($_POST['termino'] ?? '');
        if ($termino === '') { header("Location: index.php?action=servicios"); exit(); }
        $servicios = $this->modelo->buscarServicio($termino);
        include __DIR__ . '/../view/servicios/index.php';
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $servicio = $this->modelo->getServicio($id);
        if (!$servicio) { header("Location: index.php?action=servicios"); exit(); }
        include __DIR__ . '/../view/servicios/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=servicios"); exit(); }
        $ok = $this->modelo->crearServicio($_POST, $_SESSION['usuario']['id']);
        header($ok ? "Location: index.php?action=servicios" : "Location: index.php?action=servicio_new&error=1");
        exit();
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=servicios"); exit(); }
        $ok = $this->modelo->actualizarServicio($_POST);
        header($ok ? "Location: index.php?action=servicios" : "Location: index.php?action=servicio_edit&id=" . (int)$_POST['id_servicio'] . "&error=1");
        exit();
    }

    public function toggle(): void {
        $id = (int)($_POST['id_servicio'] ?? 0);
        $this->modelo->toggleEstado($id);
        header("Location: index.php?action=servicios");
        exit();
    }
}
