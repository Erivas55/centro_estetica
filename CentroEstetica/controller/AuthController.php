<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class AuthController {

    private $modelo;

    public function __construct() {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new UsuarioModel($conexion);
    }

    /**
     * Muestra el formulario de login
     */
    public function index(): void {
        // Si ya hay sesión activa, redirigir directo al sistema
        if (!empty($_SESSION['usuario'])) {
            header("Location: index.php?action=usuarios");
            exit();
        }
        include __DIR__ . '/../view/auth/index.php';
    }

    /**
     * Procesa el formulario de login
     */
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=login");
            exit();
        }

        $identificador = trim($_POST['identificador'] ?? '');
        $clave         = trim($_POST['clave'] ?? '');

        // Validar que no vengan vacíos
        if ($identificador === '' || $clave === '') {
            header("Location: index.php?action=login&error=campos_vacios");
            exit();
        }

        // Buscar usuario activo por username o código
        $usuario = $this->modelo->getUsuarioParaLogin($identificador);

        // Usuario no existe o está inactivo
        if (!$usuario) {
            header("Location: index.php?action=login&error=credenciales");
            exit();
        }

        // Verificar contraseña
        if ($clave !== $usuario['clave']) {
            header("Location: index.php?action=login&error=credenciales");
            exit();
        }

        // Login exitoso — guardar en sesión solo lo necesario (nunca la clave)
        $_SESSION['usuario'] = [
            'id'       => $usuario['id'],
            'codigo'   => $usuario['codigo'],
            'nombre'   => $usuario['nombre'],
            'username' => $usuario['username'],
        ];

        header("Location: index.php?action=usuarios");
        exit();
    }

    /**
     * Cierra la sesión
     */
    public function logout(): void {
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }
}
