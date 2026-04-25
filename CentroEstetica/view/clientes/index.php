<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'clientes'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Clientes</span>
        <a class="btn-primary" href="index.php?action=cliente_new">+ Nuevo cliente</a>
    </div>

    <form class="search-bar" method="POST" action="index.php?action=cliente_search">
        <input type="text" name="termino" placeholder="Buscar por nombre o apellido...">
        <button class="btn-secondary" type="submit">Buscar</button>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes ?? [] as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($c['apellido']); ?></td>
                    <td><?php echo htmlspecialchars($c['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($c['correo']); ?></td>
                    <td><span class="badge <?php echo $c['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $c['estado'] == 1 ? 'Activo' : 'Inactivo'; ?></span></td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=cliente_edit&id=<?php echo $c['id_cliente']; ?>">Editar</a>
                        <form method="POST" action="index.php?action=cliente_delete" style="display:inline;">
                            <input type="hidden" name="id_cliente" value="<?php echo $c['id_cliente']; ?>">
                            <?php if ($c['estado'] == 1): ?>
                                <button class="btn-delete" type="submit" onclick="return confirm('¿Desactivar a <?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellido']); ?>?');">Desactivar</button>
                            <?php else: ?>
                                <button class="btn-edit" type="submit" onclick="return confirm('¿Activar a <?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellido']); ?>?');">Activar</button>
                            <?php endif; ?>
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
