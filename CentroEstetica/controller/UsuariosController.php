<?php

require_once __DIR__ . "/../models/UsuarioModel.php";
require_once __DIR__ . "/../models/Conexion.php";

class UsuariosController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new UsuarioModel($conexion);
    }

    /**
     * INDEX
     */
    public function index(): void {
        $usuarios = $this->modelo->getUsuarios();
        include __DIR__ . "/../view/index.php";
    }

    /**
     * NEW
     */
    public function new(): void {
        include __DIR__ . "/../view/new.php";
    }

    /**
     * SEARCH BY NAME
     */
    public function search(): void {
        $nombre = trim($_POST['nombre'] ?? '');
        
        if ($nombre === '') {
            // Si buscan vacío, redirigir al index normal
            header("Location: index.php?action=usuarios");
            exit();
        }
        
        $usuarios = $this->modelo->buscarUsuarioNombre($nombre);
        include __DIR__ . "/../view/index.php";
    }

    /**
     * EDIT
     */
    public function edit(): void {
        $codigo = $_GET['codigo'] ?? null;
        $usuario = $this->modelo->getUsuario($codigo);
        if (!$usuario) {
            header("Location: index.php?action=usuarios");
            exit();
        }
        include __DIR__ . "/../view/edit.php";
    }

    /**
     * CREATE
     * CORRECCIÓN: verificar método POST primero, luego redirigir según resultado
     */
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=usuarios");
            exit();
        }

        $ok = $this->modelo->crearUsuario($_POST);

        if ($ok) {
            header("Location: index.php?action=usuarios");
        } else {
            header("Location: index.php?action=usuario_new&error=1");
        }
        exit();
    }

    /**
     * UPDATE
     * CORRECCIÓN: verificar método POST primero, pasar codigo_original oculto
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=usuarios");
            exit();
        }

        $ok = $this->modelo->actualizarUsuario($_POST);

        if ($ok) {
            header("Location: index.php?action=usuarios");
        } else {
            $codigo = $_POST['codigo_original'] ?? '';
            header("Location: index.php?action=usuario_edit&codigo=" . urlencode($codigo) . "&error=1");
        }
        exit();
    }

    /**
     * DELETE
     */
    public function delete(): void {
        $codigo = $_POST['codigo'] ?? null;
        $this->modelo->eliminarUsuario($codigo);
        header("Location: index.php?action=usuarios");
        exit();
    }

}
