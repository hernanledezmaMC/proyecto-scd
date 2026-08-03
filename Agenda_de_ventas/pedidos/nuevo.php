<?php
include '../config/database.php';
include '../auth/sesion.php';
verificar_login();
$pagina_actual = 'pedidos';

if (!isset($_GET['cliente_id']) || !is_numeric($_GET['cliente_id'])) { header("Location: lista.php"); exit; }
$cliente_id = (int)$_GET['cliente_id'];

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id");
$stmt->execute([':id' => $cliente_id]);
$cliente = $stmt->fetch();
if (!$cliente) { header("Location: ../clientes/buscar.php"); exit; }

$stmt2 = $pdo->prepare("SELECT * FROM productos WHERE activo = 1 ORDER BY categoria, nombre");
$stmt2->execute();
$productos = $stmt2->fetchAll();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cantidades = $_POST['cantidad'] ?? [];
    $items = [];
    foreach ($cantidades as $pid => $cant) {
        $cant = (int)$cant;
        if ($cant > 0) $items[(int)$pid] = $cant;
    }

    // Validación backend
    if (count($items) === 0) {
        $error = "Tenés que seleccionar al menos un producto.";
    } else {
        $notas = trim($_POST['notas'] ?? '');
        $total = 0;

        $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_id, notas, total) VALUES (:cliente_id, :notas, 0)");
        $stmt->execute([':cliente_id' => $cliente_id, ':notas' => $notas]);
        $pedido_id = $pdo->lastInsertId();

        foreach ($items as $pid => $cant) {
            $sp = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
            $sp->execute([':id' => $pid]);
            $prod = $sp->fetch();
            if ($prod) {
                $pu  = (float)$prod['precio'];
                $sub = $pu * $cant;
                $total += $sub;
                $si = $pdo->prepare("INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio_unitario, subtotal)
                                     VALUES (:pedido_id, :producto_id, :cantidad, :precio_unitario, :subtotal)");
                $si->execute([
                    ':pedido_id'       => $pedido_id,
                    ':producto_id'     => $pid,
                    ':cantidad'        => $cant,
                    ':precio_unitario' => $pu,
                    ':subtotal'        => $sub,
                ]);
            }
        }

        $su = $pdo->prepare("UPDATE pedidos SET total = :total WHERE id = :id");
        $su->execute([':total' => $total, ':id' => $pedido_id]);
        header("Location: lista.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nuevo Pedido</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
    <style>
        .alerta-productos {
            background: var(--danger-light);
            color: var(--danger);
            border-left: 4px solid var(--danger);
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            margin-bottom: 16px;
            display: none;
        }
        .alerta-productos.visible { display: block; }
    </style>
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper" style="max-width:680px">
    <div class="page-header">
        <div>
            <div class="page-title">Nuevo Pedido</div>
            <div class="page-subtitle">Para: <strong><?= htmlspecialchars($cliente['nombre']) ?></strong> — <?= htmlspecialchars($cliente['zona'] ?: 'Sin zona') ?></div>
        </div>
        <a href="../clientes/perfil.php?id=<?= $cliente_id ?>" class="btn btn-secondary">← Perfil</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="formPedido" novalidate>
        <div class="card">
            <div class="card-title">Seleccioná los productos</div>

            <!-- Alerta frontend -->
            <div class="alerta-productos" id="alertaProductos">
                ⚠️ Tenés que seleccionar al menos un producto.
            </div>

            <?php
            $cat_actual = null;
            foreach ($productos as $p):
                if ($p['categoria'] !== $cat_actual):
                    $cat_actual = $p['categoria'];
            ?>
                <div class="category-label">📂 <?= htmlspecialchars($cat_actual ?: 'Sin categoría') ?></div>
            <?php endif; ?>
                <div class="product-row">
                    <span class="product-name"><?= htmlspecialchars($p['nombre']) ?></span>
                    <span class="product-price">$<?= number_format($p['precio'], 2, ',', '.') ?></span>
                    <div class="qty-control">
                        <button type="button" onclick="cambiar(<?= $p['id'] ?>, -1)">−</button>
                        <input type="number" id="c<?= $p['id'] ?>" name="cantidad[<?= $p['id'] ?>]"
                               value="0" min="0" onchange="calcTotal()">
                        <button type="button" onclick="cambiar(<?= $p['id'] ?>, 1)">+</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <div class="form-group" style="margin-bottom:0">
                <label>Notas del pedido</label>
                <textarea class="form-control" name="notas"
                          placeholder="Ej: entregar por la tarde..."></textarea>
            </div>
        </div>

        <div class="total-box">
            <span>Total del pedido</span>
            <span id="total-display">$0,00</span>
        </div>

        <button type="submit" class="btn btn-success btn-block btn-lg">✅ Confirmar Pedido</button>
    </form>
</div>

<script>
const precios = {
    <?php foreach ($productos as $p): ?>
    <?= $p['id'] ?>: <?= $p['precio'] ?>,
    <?php endforeach; ?>
};

function cambiar(id, d) {
    const input = document.getElementById('c' + id);
    input.value = Math.max(0, parseInt(input.value || 0) + d);
    calcTotal();
}

function calcTotal() {
    let t = 0;
    for (const id in precios) {
        const el = document.getElementById('c' + id);
        if (el) t += precios[id] * parseInt(el.value || 0);
    }
    document.getElementById('total-display').textContent =
        '$' + t.toLocaleString('es-AR', { minimumFractionDigits: 2 });
}

// Validación frontend — verifica que haya al menos un producto seleccionado
document.getElementById('formPedido').addEventListener('submit', function(e) {
    let totalCantidad = 0;
    for (const id in precios) {
        const el = document.getElementById('c' + id);
        if (el) totalCantidad += parseInt(el.value || 0);
    }

    if (totalCantidad === 0) {
        document.getElementById('alertaProductos').classList.add('visible');
        e.preventDefault();
        // Scrolleamos al principio para que vea el mensaje
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else {
        document.getElementById('alertaProductos').classList.remove('visible');
    }
});
</script>
</body>
</html>