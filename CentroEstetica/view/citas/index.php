<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'citas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Citas</span>
        <a class="btn-primary" href="index.php?action=cita_new">+ Nueva cita</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Cliente</th>
                    <th>Especialista</th>
                    <th>Servicio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($citas ?? [] as $c): ?>
                <tr>
                    <td><?php echo $c['id_cita']; ?></td>
                    <td><?php echo $c['fecha']; ?></td>
                    <td><?php echo $c['hora']; ?></td>
                    <td><?php echo htmlspecialchars($c['cliente_nombre']); ?></td>
                    <td><?php echo htmlspecialchars($c['especialista_nombre']); ?></td>
                    <td><?php echo htmlspecialchars($c['servicio_nombre']); ?></td>
                    <td>
                        <span class="badge <?php echo $c['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>">
                            <?php echo $c['estado'] == 1 ? 'Activa' : 'Cancelada'; ?>
                        </span>
                    </td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=cita_edit&id=<?php echo $c['id_cita']; ?>">Editar</a>
                        <form method="POST" action="index.php?action=cita_toggle" style="display:inline;">
                            <input type="hidden" name="id_cita" value="<?php echo $c['id_cita']; ?>">
                            <button class="<?php echo $c['estado'] == 1 ? 'btn-delete' : 'btn-edit'; ?>" type="submit"
                                onclick="return confirm('¿<?php echo $c['estado'] == 1 ? 'Cancelar' : 'Reactivar'; ?> esta cita?');">
                                <?php echo $c['estado'] == 1 ? 'Cancelar' : 'Reactivar'; ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
