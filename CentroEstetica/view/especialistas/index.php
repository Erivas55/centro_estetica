<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especialistas — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'especialistas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Especialistas</span>
        <a class="btn-primary" href="index.php?action=especialista_new">+ Nuevo especialista</a>
    </div>

    <form class="search-bar" method="POST" action="index.php?action=especialista_search">
        <input type="text" name="termino" placeholder="Buscar por nombre o especialidad...">
        <button class="btn-secondary" type="submit">Buscar</button>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($especialistas ?? [] as $e): ?>
                <tr>
                    <td><?php echo htmlspecialchars($e['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($e['especialidad']); ?></td>
                    <td><?php echo htmlspecialchars($e['telefono']); ?></td>
                    <td><span class="badge <?php echo $e['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $e['estado'] == 1 ? 'Activo' : 'Inactivo'; ?></span></td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=especialista_edit&id=<?php echo $e['id_especialista']; ?>">Editar</a>
                        <form method="POST" action="index.php?action=especialista_toggle" style="display:inline;">
                            <input type="hidden" name="id_especialista" value="<?php echo $e['id_especialista']; ?>">
                            <button class="<?php echo $e['estado'] == 1 ? 'btn-delete' : 'btn-edit'; ?>" type="submit"
                                onclick="return confirm('¿<?php echo $e['estado'] == 1 ? 'Desactivar' : 'Activar'; ?> a <?php echo htmlspecialchars($e['nombre']); ?>?');">
                                <?php echo $e['estado'] == 1 ? 'Desactivar' : 'Activar'; ?>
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
