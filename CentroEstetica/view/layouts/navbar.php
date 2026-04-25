<nav class="navbar">
    <a class="navbar-brand" href="index.php?action=clientes">Centro Estética</a>
    <div class="navbar-links">
        <a class="nav-link <?php echo ($currentPage ?? '') === 'clientes'    ? 'active' : ''; ?>" href="index.php?action=clientes">Clientes</a>
        <a class="nav-link <?php echo ($currentPage ?? '') === 'especialistas' ? 'active' : ''; ?>" href="index.php?action=especialistas">Especialistas</a>
        <a class="nav-link <?php echo ($currentPage ?? '') === 'servicios'   ? 'active' : ''; ?>" href="index.php?action=servicios">Servicios</a>
        <a class="nav-link <?php echo ($currentPage ?? '') === 'productos'   ? 'active' : ''; ?>" href="index.php?action=productos">Productos</a>
        <a class="nav-link <?php echo ($currentPage ?? '') === 'citas'       ? 'active' : ''; ?>" href="index.php?action=citas">Citas</a>
        <a class="nav-link <?php echo ($currentPage ?? '') === 'ventas'      ? 'active' : ''; ?>" href="index.php?action=ventas">Ventas</a>
        <a class="nav-link <?php echo ($currentPage ?? '') === 'usuarios'    ? 'active' : ''; ?>" href="index.php?action=usuarios">Usuarios</a>
    </div>
    <div class="navbar-user">
        <span><?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></span>
        <a class="btn-logout" href="index.php?action=logout">Salir</a>
    </div>
</nav>
