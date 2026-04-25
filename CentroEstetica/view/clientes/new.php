<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Cliente — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'clientes'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Nuevo Cliente</span>
        <a class="btn-secondary" href="index.php?action=clientes">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al crear el cliente.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=cliente_create" method="POST">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Apellido</label>
                <input type="text" name="apellido" required>
            </div>
            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono">
            </div>
            <div class="form-group">
                <label>Correo</label>
                <input type="email" name="correo">
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Crear cliente</button>
                <a class="btn-secondary" href="index.php?action=clientes">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
