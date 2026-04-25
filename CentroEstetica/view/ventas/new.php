<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Venta — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .venta-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; align-items: start; }
        .detalles-card { background:#fff; border:0.5px solid #e0e0e0; border-radius:10px; padding:1.25rem; }
        .detalles-card h3 { font-size:14px; font-weight:500; margin-bottom:1rem; }
        .detalle-row { display:grid; grid-template-columns: 120px 1fr 80px 90px 90px 32px; gap:8px; align-items:center; margin-bottom:8px; }
        .detalle-row select, .detalle-row input { width:100%; padding:6px 8px; font-size:13px; border:0.5px solid #e0e0e0; border-radius:6px; outline:none; background:#fff; }
        .detalle-row select:focus, .detalle-row input:focus { border-color:#aaa; }
        .detalle-header { display:grid; grid-template-columns: 120px 1fr 80px 90px 90px 32px; gap:8px; margin-bottom:6px; }
        .detalle-header span { font-size:11px; font-weight:500; color:#888; }
        .btn-remove { background:none; border:none; cursor:pointer; color:#c0392b; font-size:16px; padding:4px; }
        .btn-add-row { background:none; border:0.5px dashed #ccc; border-radius:6px; padding:7px 14px; font-size:13px; color:#666; cursor:pointer; width:100%; margin-top:8px; }
        .btn-add-row:hover { background:#f0f2f5; }
        .total-row { display:flex; justify-content:flex-end; align-items:center; gap:12px; margin-top:1rem; padding-top:1rem; border-top:0.5px solid #e0e0e0; }
        .total-label { font-size:14px; color:#666; }
        .total-value { font-size:20px; font-weight:600; }
        @media(max-width:800px){ .venta-grid{ grid-template-columns:1fr; } }
    </style>
</head>
<body>

<?php $currentPage = 'ventas'; include __DIR__ . '/../layouts/navbar.php'; ?>

<div class="page">
    <div class="page-header">
        <span class="page-title">Nueva Venta</span>
        <a class="btn-secondary" href="index.php?action=ventas">← Volver</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <?php if ($_GET['error'] === 'stock'): ?>
            <div class="alert alert-error">Stock insuficiente para uno o más productos.</div>
        <?php else: ?>
            <div class="alert alert-error">Por favor selecciona un cliente y al menos un ítem.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="index.php?action=venta_create" method="POST" id="formVenta">
    <div class="venta-grid">

        <!-- Panel izquierdo: cliente -->
        <div class="form-card">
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
            <div class="total-row">
                <span class="total-label">Total:</span>
                <span class="total-value" id="totalDisplay">Q 0.00</span>
            </div>
            <div class="form-actions" style="margin-top:1rem;">
                <button class="btn-primary" type="submit" style="width:100%;padding:9px;">Guardar venta</button>
            </div>
        </div>

        <!-- Panel derecho: detalles -->
        <div class="detalles-card">
            <h3>Ítems de la venta</h3>

            <div class="detalle-header">
                <span>Tipo</span>
                <span>Ítem</span>
                <span>Cant.</span>
                <span>Precio unit.</span>
                <span>Subtotal</span>
                <span></span>
            </div>

            <div id="detallesContainer">
                <!-- Las filas se generan con JS -->
            </div>

            <button type="button" class="btn-add-row" onclick="agregarFila()">+ Agregar ítem</button>
        </div>

    </div>
    </form>
</div>

<script>
const productos = <?php echo json_encode(array_values(array_filter($productos, fn($p) => $p['estado'] == 1))); ?>;
const servicios = <?php echo json_encode(array_values(array_filter($servicios, fn($s) => $s['estado'] == 1))); ?>;

let filaIndex = 0;

function agregarFila() {
    const container = document.getElementById('detallesContainer');
    const div = document.createElement('div');
    div.className = 'detalle-row';
    div.id = 'fila_' + filaIndex;
    div.innerHTML = `
        <select name="tipo[]" onchange="cambiarTipo(${filaIndex}, this)">
            <option value="producto">Producto</option>
            <option value="servicio">Servicio</option>
        </select>
        <select name="id_item[]" id="item_${filaIndex}" onchange="setPrecio(${filaIndex})">
            ${opcionesProductos()}
        </select>
        <input type="number" name="cantidad[]" id="cant_${filaIndex}" value="1" min="1" onchange="calcularSubtotal(${filaIndex})">
        <input type="number" name="precio[]" id="precio_${filaIndex}" step="0.01" min="0" onchange="calcularSubtotal(${filaIndex})" readonly>
        <input type="text" id="subtotal_${filaIndex}" value="Q 0.00" readonly style="background:#fafafa;">
        <button type="button" class="btn-remove" onclick="eliminarFila(${filaIndex})">×</button>
    `;
    container.appendChild(div);
    setPrecio(filaIndex);
    filaIndex++;
    calcularTotal();
}

function opcionesProductos() {
    return productos.map(p => `<option value="${p.id_producto}" data-precio="${p.precio}">${p.nombre} (Stock: ${p.stock})</option>`).join('');
}

function opcionesServicios() {
    return servicios.map(s => `<option value="${s.id_servicio}" data-precio="${s.precio}">${s.nombre}</option>`).join('');
}

function cambiarTipo(idx, sel) {
    const itemSel = document.getElementById('item_' + idx);
    itemSel.innerHTML = sel.value === 'producto' ? opcionesProductos() : opcionesServicios();
    setPrecio(idx);
}

function setPrecio(idx) {
    const itemSel = document.getElementById('item_' + idx);
    const opt = itemSel.options[itemSel.selectedIndex];
    const precio = opt ? parseFloat(opt.dataset.precio) || 0 : 0;
    document.getElementById('precio_' + idx).value = precio.toFixed(2);
    calcularSubtotal(idx);
}

function calcularSubtotal(idx) {
    const cant   = parseFloat(document.getElementById('cant_' + idx).value) || 0;
    const precio = parseFloat(document.getElementById('precio_' + idx).value) || 0;
    const sub    = cant * precio;
    document.getElementById('subtotal_' + idx).value = 'Q ' + sub.toFixed(2);
    calcularTotal();
}

function eliminarFila(idx) {
    const fila = document.getElementById('fila_' + idx);
    if (fila) fila.remove();
    calcularTotal();
}

function calcularTotal() {
    let total = 0;
    document.querySelectorAll('[id^="subtotal_"]').forEach(el => {
        total += parseFloat(el.value.replace('Q ', '')) || 0;
    });
    document.getElementById('totalDisplay').textContent = 'Q ' + total.toFixed(2);
}

// Agregar primera fila al cargar
agregarFila();
</script>

</body>
</html>
