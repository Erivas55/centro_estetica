<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Cita — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'citas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Nueva Cita</span>
        <a class="btn-secondary" href="index.php?action=citas">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">Ocurrió un error al crear la cita.</div>
    <?php endif; ?>

    <div class="form-card">
        <form action="index.php?action=cita_create" method="POST">
            <div class="form-group">
                <label>Cliente</label>
                <select name="id_cliente" required>
                    <option value="">Seleccionar cliente...</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?php echo $c['id_cliente']; ?>">
                            <?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellido']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Especialista</label>
                <select name="id_especialista" required>
                    <option value="">Seleccionar especialista...</option>
                    <?php foreach ($especialistas as $e): ?>
                        <option value="<?php echo $e['id_especialista']; ?>">
                            <?php echo htmlspecialchars($e['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Servicio</label>
                <select name="id_servicio" required>
                    <option value="">Seleccionar servicio...</option>
                    <?php foreach ($servicios as $s): ?>
                        <option value="<?php echo $s['id_servicio']; ?>">
                            <?php echo htmlspecialchars($s['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Fecha</label>
                <input type="date" name="fecha" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Hora</label>
                <input type="time" name="hora" required>
            </div>
            <div class="form-actions">
                <button class="btn-primary" type="submit">Crear cita</button>
                <a class="btn-secondary" href="index.php?action=citas">Cancelar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
