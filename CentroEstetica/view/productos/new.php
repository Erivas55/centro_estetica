<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'productos'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Nuevo Producto</span>
        <a class="btn-secondary" href="index.php?action=productos">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al crear el producto.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=producto_create" method="POST">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Precio (Q)</label>
                <input type="number" name="precio" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" min="0" value="0" required>
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Crear producto</button>
                <a class="btn-secondary" href="index.php?action=productos">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
