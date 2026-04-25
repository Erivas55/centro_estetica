<?php

require_once __DIR__ . '/../models/CitaModel.php';
require_once __DIR__ . '/../models/EspecialistaModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/ServicioModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class CitasController {
    private $modelo;
    private $modeloEspecialista;
    private $modeloCliente;
    private $modeloServicio;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo             = new CitaModel($conexion);
        $this->modeloEspecialista = new EspecialistaModel($conexion);
        $this->modeloCliente      = new ClienteModel($conexion);
        $this->modeloServicio     = new ServicioModel($conexion);
    }

    public function index(): void {
        $citas = $this->modelo->getCitas();
        include __DIR__ . '/../view/citas/index.php';
    }

    public function new(): void {
        $clientes      = $this->modeloCliente->getClientes();
        $especialistas = $this->modeloEspecialista->getEspecialistasActivos();
        $servicios     = $this->modeloServicio->getServicios();
        include __DIR__ . '/../view/citas/new.php';
    }

    public function edit(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $cita = $this->modelo->getCita($id);
        if (!$cita) { header("Location: index.php?action=citas"); exit(); }
        $clientes      = $this->modeloCliente->getClientes();
        $especialistas = $this->modeloEspecialista->getEspecialistasActivos();
        $servicios     = $this->modeloServicio->getServicios();
        include __DIR__ . '/../view/citas/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=citas"); exit(); }
        $ok = $this->modelo->crearCita($_POST, $_SESSION['usuario']['id']);
        header($ok ? "Location: index.php?action=citas" : "Location: index.php?action=cita_new&error=1");
        exit();
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php?action=citas"); exit(); }
        $ok = $this->modelo->actualizarCita($_POST);
        header($ok ? "Location: index.php?action=citas" : "Location: index.php?action=cita_edit&id=" . (int)$_POST['id_cita'] . "&error=1");
        exit();
    }

    public function toggle(): void {
        $id   = (int)($_POST['id_cita'] ?? 0);
        $cita = $this->modelo->getCita($id);
        if (!$cita) { header("Location: index.php?action=citas"); exit(); }
        if ($cita['estado'] == 1) {
            $this->modelo->cancelarCita($id);
        } else {
            $this->modelo->reactivarCita($id);
        }
        header("Location: index.php?action=citas");
        exit();
    }
}
