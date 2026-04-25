<?php

require_once __DIR__ . '/../models/EspecialistaModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class EspecialistasController {
    private $modelo;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new EspecialistaModel($conexion);
    }

    public function index(): void {
        $especialistas = $this->modelo->getEspecialistas();
        include __DIR__ . '/../view/especialistas/index.php';
    }

    public function new(): void {
        include __DIR__ . '/../view/especialistas/new.php';
    }

    public function search(): void {
        $termino = trim($_POST['termino'] ?? '');
        if ($termino === '') { header("Location: index.php?action=especialistas"); exit(); }
        $especialistas = $this->modelo->buscarEspecialista($termino);
        include __DIR__ . '/../view/especialistas/index.php';
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $especialista = $this->modelo->getEspecialista($id);
        if (!$especialista) { header("Location: index.php?action=especialistas"); exit(); }
        include __DIR__ . '/../view/especialistas/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=especialistas"); exit(); }
        $ok = $this->modelo->crearEspecialista($_POST, $_SESSION['usuario']['id']);
        header($ok ? "Location: index.php?action=especialistas" : "Location: index.php?action=especialista_new&error=1");
        exit();
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=especialistas"); exit(); }
        $ok = $this->modelo->actualizarEspecialista($_POST);
        header($ok ? "Location: index.php?action=especialistas" : "Location: index.php?action=especialista_edit&id=" . (int)$_POST['id_especialista'] . "&error=1");
        exit();
    }

    public function toggle(): void {
        $id = (int)($_POST['id_especialista'] ?? 0);
        $this->modelo->toggleEstado($id);
        header("Location: index.php?action=especialistas");
        exit();
    }
}
