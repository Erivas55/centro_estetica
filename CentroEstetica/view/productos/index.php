<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'productos'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Productos</span>
        <a class="btn-primary" href="index.php?action=producto_new">+ Nuevo producto</a>
    </div>

    <form class="search-bar" method="POST" action="index.php?action=producto_search">
        <input type="text" name="termino" placeholder="Buscar por nombre...">
        <button class="btn-secondary" type="submit">Buscar</button>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos ?? [] as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                    <td>Q <?php echo number_format($p['precio'], 2); ?></td>
                    <td><?php echo $p['stock']; ?></td>
                    <td><span class="badge <?php echo $p['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $p['estado'] == 1 ? 'Activo' : 'Inactivo'; ?></span></td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=producto_edit&id=<?php echo $p['id_producto']; ?>">Editar</a>
                        <form method="POST" action="index.php?action=producto_toggle" style="display:inline;">
                            <input type="hidden" name="id_producto" value="<?php echo $p['id_producto']; ?>">
                            <button class="<?php echo $p['estado'] == 1 ? 'btn-delete' : 'btn-edit'; ?>" type="submit" onclick="return confirm('¿<?php echo $p['estado'] == 1 ? 'Desactivar' : 'Activar'; ?> este producto?');">
                                <?php echo $p['estado'] == 1 ? 'Desactivar' : 'Activar'; ?>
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
