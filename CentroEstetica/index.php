<?php

session_start();

require "config/env.php";
require "Router.php";
require "controller/AuthController.php";
require "controller/UsuariosController.php";
require "controller/ClientesController.php";
require "controller/EspecialistasController.php";
require "controller/ServiciosController.php";
require "controller/ProductosController.php";
require "controller/CitasController.php";
require "controller/VentasController.php";

$router = new Router();
$authController      = new AuthController();
$usuariosController  = new UsuariosController();
$clientesController  = new ClientesController();
$especialistasController  = new EspecialistasController();
$serviciosController = new ServiciosController();
$productosController = new ProductosController();
$citasController     = new CitasController();
$ventasController    = new VentasController();

// ── Rutas públicas (no requieren sesión) ──────────────────────────────────────
$router->add('login',      [$authController, 'index']);
$router->add('login_post', [$authController, 'login']);
$router->add('logout',     [$authController, 'logout']);

// ── Rutas protegidas (requieren sesión) ───────────────────────────────────────
$router->add('usuarios',       [$usuariosController, 'index']);
$router->add('usuario_new',    [$usuariosController, 'new']);
$router->add('usuario_create', [$usuariosController, 'create']);
$router->add('usuario_edit',   [$usuariosController, 'edit']);
$router->add('usuario_update', [$usuariosController, 'update']);
$router->add('usuario_delete', [$usuariosController, 'delete']);
$router->add('usuario_search', [$usuariosController, 'search']);

// ── Rutas clientes ────────────────────────────────────────────────────────────
$router->add('clientes',        [$clientesController, 'index']);
$router->add('cliente_new',     [$clientesController, 'new']);
$router->add('cliente_create',  [$clientesController, 'create']);
$router->add('cliente_edit',    [$clientesController, 'edit']);
$router->add('cliente_update',  [$clientesController, 'update']);
$router->add('cliente_delete',  [$clientesController, 'delete']);
$router->add('cliente_search',  [$clientesController, 'search']);

// ── Rutas especialistas ───────────────────────────────────────────────────────
$router->add('especialistas',        [$especialistasController, 'index']);
$router->add('especialista_new',     [$especialistasController, 'new']);
$router->add('especialista_create',  [$especialistasController, 'create']);
$router->add('especialista_edit',    [$especialistasController, 'edit']);
$router->add('especialista_update',  [$especialistasController, 'update']);
$router->add('especialista_toggle',  [$especialistasController, 'toggle']);
$router->add('especialista_search',  [$especialistasController, 'search']);

// ── Rutas servicios ───────────────────────────────────────────────────────────
$router->add('servicios',        [$serviciosController, 'index']);
$router->add('servicio_new',     [$serviciosController, 'new']);
$router->add('servicio_create',  [$serviciosController, 'create']);
$router->add('servicio_edit',    [$serviciosController, 'edit']);
$router->add('servicio_update',  [$serviciosController, 'update']);
$router->add('servicio_toggle',  [$serviciosController, 'toggle']);
$router->add('servicio_search',  [$serviciosController, 'search']);

// ── Rutas productos ───────────────────────────────────────────────────────────
$router->add('productos',        [$productosController, 'index']);
$router->add('producto_new',     [$productosController, 'new']);
$router->add('producto_create',  [$productosController, 'create']);
$router->add('producto_edit',    [$productosController, 'edit']);
$router->add('producto_update',  [$productosController, 'update']);
$router->add('producto_toggle',  [$productosController, 'toggle']);
$router->add('producto_search',  [$productosController, 'search']);

// ── Rutas citas ───────────────────────────────────────────────────────────────
$router->add('citas',        [$citasController, 'index']);
$router->add('cita_new',     [$citasController, 'new']);
$router->add('cita_create',  [$citasController, 'create']);
$router->add('cita_edit',    [$citasController, 'edit']);
$router->add('cita_update',  [$citasController, 'update']);
$router->add('cita_toggle',  [$citasController, 'toggle']);

// ── Rutas ventas ──────────────────────────────────────────────────────────────
$router->add('ventas',         [$ventasController, 'index']);
$router->add('venta_new',      [$ventasController, 'new']);
$router->add('venta_create',   [$ventasController, 'create']);
$router->add('venta_detalle',  [$ventasController, 'detalle']);
$router->add('venta_anular',   [$ventasController, 'anular']);

// ── Ruta por defecto ──────────────────────────────────────────────────────────
// Si no hay sesión → login, si hay sesión → usuarios
$routeDefault = empty($_SESSION['usuario']) ? 'login' : 'usuarios';

$router->dispatch($routeDefault);
?>
