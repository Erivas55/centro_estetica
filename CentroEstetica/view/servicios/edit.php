<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Servicio — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'servicios'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Editar Servicio</span>
        <a class="btn-secondary" href="index.php?action=servicios">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al actualizar el servicio.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=servicio_update" method="POST">
            <input type="hidden" name="id_servicio" value="<?php echo $servicio['id_servicio']; ?>">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($servicio['nombre']); ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="3"><?php echo htmlspecialchars($servicio['descripcion']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Precio (Q)</label>
                <input type="number" name="precio" step="0.01" min="0" value="<?php echo $servicio['precio']; ?>" required>
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Actualizar servicio</button>
                <a class="btn-secondary" href="index.php?action=servicios">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
