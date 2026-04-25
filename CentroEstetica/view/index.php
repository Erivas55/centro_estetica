<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'usuarios'; include __DIR__ . '/layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Usuarios</span>
        <a class="btn-primary" href="index.php?action=usuario_new">+ Nuevo usuario</a>
    </div>

    <form class="search-bar" method="POST" action="index.php?action=usuario_search">
        <input type="text" name="nombre" placeholder="Buscar por nombre...">
        <button class="btn-secondary" type="submit">Buscar</button>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Username</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios ?? [] as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($u['username']); ?></td>
                    <td><span class="badge <?php echo $u['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $u['estado'] == 1 ? 'Activo' : 'Inactivo'; ?></span></td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=usuario_edit&codigo=<?php echo urlencode($u['codigo']); ?>">Editar</a>
                        <form method="POST" action="index.php?action=usuario_delete" style="display:inline;">
                            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($u['codigo']); ?>">
                            <button class="btn-delete" type="submit" onclick="return confirm('¿Eliminar a <?php echo htmlspecialchars($u['nombre']); ?>?');">Eliminar</button>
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
