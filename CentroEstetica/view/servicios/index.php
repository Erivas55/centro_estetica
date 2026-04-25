<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'servicios'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Servicios</span>
        <a class="btn-primary" href="index.php?action=servicio_new">+ Nuevo servicio</a>
    </div>

    <form class="search-bar" method="POST" action="index.php?action=servicio_search">
        <input type="text" name="termino" placeholder="Buscar por nombre...">
        <button class="btn-secondary" type="submit">Buscar</button>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($servicios ?? [] as $s): ?>
                <tr>
                    <td><?php echo htmlspecialchars($s['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($s['descripcion']); ?></td>
                    <td>Q <?php echo number_format($s['precio'], 2); ?></td>
                    <td><span class="badge <?php echo $s['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $s['estado'] == 1 ? 'Activo' : 'Inactivo'; ?></span></td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=servicio_edit&id=<?php echo $s['id_servicio']; ?>">Editar</a>
                        <form method="POST" action="index.php?action=servicio_toggle" style="display:inline;">
                            <input type="hidden" name="id_servicio" value="<?php echo $s['id_servicio']; ?>">
                            <button class="<?php echo $s['estado'] == 1 ? 'btn-delete' : 'btn-edit'; ?>" type="submit" onclick="return confirm('¿<?php echo $s['estado'] == 1 ? 'Desactivar' : 'Activar'; ?> este servicio?');">
                                <?php echo $s['estado'] == 1 ? 'Desactivar' : 'Activar'; ?>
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
