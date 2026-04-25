<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<?php $currentPage = 'ventas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Ventas</span>
        <a class="btn-primary" href="index.php?action=venta_new">+ Nueva venta</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas ?? [] as $v): ?>
                <tr>
                    <td><?php echo $v['id_venta']; ?></td>
                    <td><?php echo $v['fecha']; ?></td>
                    <td><?php echo htmlspecialchars($v['cliente_nombre']); ?></td>
                    <td>Q <?php echo number_format($v['total'], 2); ?></td>
                    <td><span class="badge <?php echo $v['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $v['estado'] == 1 ? 'Activa' : 'Anulada'; ?></span></td>
                    <td class="td-actions">
                        <a class="btn-edit" href="index.php?action=venta_detalle&id=<?php echo $v['id_venta']; ?>">Ver detalle</a>
                        <?php if ($v['estado'] == 1): ?>
                        <form method="POST" action="index.php?action=venta_anular" style="display:inline;">
                            <input type="hidden" name="id_venta" value="<?php echo $v['id_venta']; ?>">
                            <button class="btn-delete" type="submit" onclick="return confirm('¿Anular esta venta? Se devolverá el stock de los productos.');">Anular</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
