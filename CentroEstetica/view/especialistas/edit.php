<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Especialista — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'especialistas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Editar Especialista</span>
        <a class="btn-secondary" href="index.php?action=especialistas">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al actualizar el especialista.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=especialista_update" method="POST">
            <input type="hidden" name="id_especialista" value="<?php echo $especialista['id_especialista']; ?>">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($especialista['nombre']); ?>" required>
            </div>
            <div class="form-group">
                <label>Especialidad</label>
                <input type="text" name="especialidad" value="<?php echo htmlspecialchars($especialista['especialidad']); ?>" required>
            </div>
            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono" value="<?php echo htmlspecialchars($especialista['telefono']); ?>">
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Actualizar especialista</button>
                <a class="btn-secondary" href="index.php?action=especialistas">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
