<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Venta #<?php echo $venta['id_venta']; ?> — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .venta-info { display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:1rem; margin-bottom:1.5rem; }
        .info-box { background:#fff; border:0.5px solid #e0e0e0; border-radius:10px; padding:1rem; }
        .info-box .label { font-size:11px; color:#888; font-weight:500; margin-bottom:4px; }
        .info-box .value { font-size:15px; font-weight:500; }
        .total-final { text-align:right; padding:1rem 1.5rem; font-size:16px; font-weight:600; border-top:0.5px solid #e0e0e0; }
    </style>
</head>
<body>

<?php $currentPage = 'ventas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Venta #<?php echo $venta['id_venta']; ?></span>
        <a class="btn-secondary" href="index.php?action=ventas">← Volver</a>
    </div>

    <!-- Info general -->
    <div class="venta-info">
        <div class="info-box">
            <div class="label">Cliente</div>
            <div class="value"><?php echo htmlspecialchars($venta['cliente_nombre']); ?></div>
        </div>
        <div class="info-box">
            <div class="label">Fecha</div>
            <div class="value"><?php echo $venta['fecha']; ?></div>
        </div>
        <div class="info-box">
            <div class="label">Estado</div>
            <div class="value">
                <span class="badge <?php echo $venta['estado'] == 1 ? 'badge-active' : 'badge-inactive'; ?>">
                    <?php echo $venta['estado'] == 1 ? 'Activa' : 'Anulada'; ?>
                </span>
            </div>
        </div>
        <div class="info-box">
            <div class="label">Total</div>
            <div class="value">Q <?php echo number_format($venta['total'], 2); ?></div>
        </div>
    </div>

    <!-- Detalles -->
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Ítem</th>
                    <th>Cantidad</th>
                    <th>Precio unit.</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalles as $d): ?>
                <tr>
                    <td><span class="badge badge-active"><?php echo $d['tipo']; ?></span></td>
                    <td><?php echo htmlspecialchars($d['item_nombre']); ?></td>
                    <td><?php echo $d['cantidad']; ?></td>
                    <td>Q <?php echo number_format($d['precio'], 2); ?></td>
                    <td>Q <?php echo number_format($d['subtotal'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total-final">Total: Q <?php echo number_format($venta['total'], 2); ?></div>
    </div>

    <?php if ($venta['estado'] == 1): ?>
    <div style="margin-top:1rem;">
        <form method="POST" action="index.php?action=venta_anular" style="display:inline;">
            <input type="hidden" name="id_venta" value="<?php echo $venta['id_venta']; ?>">
            <button class="btn-delete" type="submit" onclick="return confirm('¿Anular esta venta? Se devolverá el stock de los productos.');">Anular venta</button>
        </form>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
