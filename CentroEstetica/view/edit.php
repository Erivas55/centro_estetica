<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'usuarios'; include __DIR__ . '/layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Editar Usuario</span>
        <a class="btn-secondary" href="index.php?action=usuarios">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al actualizar el usuario.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=usuario_update" method="POST">
            <input type="hidden" name="codigo_original" value="<?php echo htmlspecialchars($usuario['codigo']); ?>">
            <div class="form-group">
                <label>Código</label>
                <input type="text" name="codigo" value="<?php echo htmlspecialchars($usuario['codigo']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($usuario['username']); ?>" required>
            </div>
            <div class="form-group">
                <label>Estado</label>
                <select name="estado">
                    <option value="1" <?php echo $usuario['estado'] == 1 ? 'selected' : ''; ?>>Activo</option>
                    <option value="0" <?php echo $usuario['estado'] == 0 ? 'selected' : ''; ?>>Inactivo</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nueva clave (dejar vacío para no cambiar)</label>
                <input type="password" name="clave">
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Actualizar usuario</button>
                <a class="btn-secondary" href="index.php?action=usuarios">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
