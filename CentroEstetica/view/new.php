<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Usuario — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'usuarios'; include __DIR__ . '/layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Nuevo Usuario</span>
        <a class="btn-secondary" href="index.php?action=usuarios">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al crear el usuario.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=usuario_create" method="POST">
            <div class="form-group">
                <label>Código</label>
                <input type="text" name="codigo" required>
            </div>
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Clave</label>
                <input type="password" name="clave" required>
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Crear usuario</button>
                <a class="btn-secondary" href="index.php?action=usuarios">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
