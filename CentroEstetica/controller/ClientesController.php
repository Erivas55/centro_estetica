<?php

require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class ClientesController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new ClienteModel($conexion);
    }

    public function index(): void {
        $clientes = $this->modelo->getClientes();
        include __DIR__ . '/../view/clientes/index.php';
    }

    public function new(): void {
        include __DIR__ . '/../view/clientes/new.php';
    }

    public function search(): void {
        $termino = trim($_POST['termino'] ?? '');
        if ($termino === '') {
            header("Location: index.php?action=clientes");
            exit();
        }
        $clientes = $this->modelo->buscarCliente($termino);
        include __DIR__ . '/../view/clientes/index.php';
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $cliente = $this->modelo->getCliente($id);
        if (!$cliente) {
            header("Location: index.php?action=clientes");
            exit();
        }
        include __DIR__ . '/../view/clientes/edit.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=clientes");
            exit();
        }
        $id_usuario = $_SESSION['usuario']['id'];
        $ok = $this->modelo->crearCliente($_POST, $id_usuario);
        if ($ok) {
            header("Location: index.php?action=clientes");
        } else {
            header("Location: index.php?action=cliente_new&error=1");
        }
        exit();
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=clientes");
            exit();
        }
        $ok = $this->modelo->actualizarCliente($_POST);
        if ($ok) {
            header("Location: index.php?action=clientes");
        } else {
            header("Location: index.php?action=cliente_edit&id=" . (int)$_POST['id_cliente'] . "&error=1");
        }
        exit();
    }

    public function delete(): void {
        $id = (int)($_POST['id_cliente'] ?? 0);
        $this->modelo->eliminarCliente($id);
        header("Location: index.php?action=clientes");
        exit();
    }
}
