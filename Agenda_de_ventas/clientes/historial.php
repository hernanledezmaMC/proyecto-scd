<?php
include '../config/database.php';
include '../auth/sesion.php';
verificar_login();
$pagina_actual = 'buscar';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header("Location: buscar.php"); exit; }
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id");
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch();
if (!$cliente) { header("Location: buscar.php"); exit; }

$stmt2 = $pdo->prepare("SELECT * FROM pedidos WHERE cliente_id = :id ORDER BY fecha DESC");
$stmt2->execute([':id' => $id]);
$todos = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Historial — <?= htmlspecialchars($cliente['nombre']) ?></title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
    <style>
        .pedido-card { border: 1px solid var(--gray-200); border-radius: var(--radius); margin-bottom: 12px; overflow: hidden; }
        .pedido-header { padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: var(--white); }
        .pedido-header:hover { background: var(--gray-50); }
        .pedido-detalle { display: none; border-top: 1px solid var(--gray-100); padding: 16px 18px; background: var(--gray-50); }
        .pedido-detalle.abierto { display: block; }
    </style>
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="page-title">Historial de <?= htmlspecialchars($cliente['nombre']) ?></div>
            <div class="page-subtitle">Todos los pedidos del cliente</div>
        </div>
        <div style="display:flex;gap:8px">
            <a href="perfil.php?id=<?= $id ?>" class="btn btn-secondary">← Perfil</a>
            <a href="../pedidos/nuevo.php?cliente_id=<?= $id ?>" class="btn btn-success">+ Nuevo Pedido</a>
        </div>
    </div>

    <?php if (count($todos) === 0): ?>
        <div class="card">
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Este cliente no tiene pedidos todavía.</p>
                <a href="../pedidos/nuevo.php?cliente_id=<?= $id ?>" class="btn btn-success">+ Crear primer pedido</a>
            </div>
        </div>
    <?php else:
        $total_gastado    = array_sum(array_column($todos, 'total'));
        $cantidad_pedidos = count($todos);
        $promedio         = $cantidad_pedidos > 0 ? $total_gastado / $cantidad_pedidos : 0;
    ?>
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-number"><?= $cantidad_pedidos ?></div>
                <div class="stat-label">Pedidos totales</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?= number_format($total_gastado, 0, ',', '.') ?></div>
                <div class="stat-label">Total comprado</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?= number_format($promedio, 0, ',', '.') ?></div>
                <div class="stat-label">Promedio por pedido</div>
            </div>
        </div>

        <?php foreach ($todos as $p): ?>
        <div class="pedido-card">
            <div class="pedido-header" onclick="toggle(<?= $p['id'] ?>)">
                <div>
                    <strong>Pedido #<?= $p['id'] ?></strong>
                    <span class="badge badge-<?= $p['estado'] ?>" style="margin-left:8px"><?= ucfirst($p['estado']) ?></span>
                    <div style="font-size:13px;color:var(--gray-400);margin-top:2px">
                        📅 <?= date('d/m/Y H:i', strtotime($p['fecha'])) ?>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px">
                    <strong style="font-size:16px;color:var(--primary)">$<?= number_format($p['total'], 2, ',', '.') ?></strong>
                    <span style="color:var(--gray-400)" id="flecha_<?= $p['id'] ?>">▼</span>
                </div>
            </div>
            <div class="pedido-detalle" id="det_<?= $p['id'] ?>">
                <?php
                $si = $pdo->prepare("
                    SELECT pedido_items.*, productos.nombre AS prod_nombre
                    FROM pedido_items
                    JOIN productos ON pedido_items.producto_id = productos.id
                    WHERE pedido_items.pedido_id = :id
                ");
                $si->execute([':id' => $p['id']]);
                $items = $si->fetchAll();
                ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr><th>Producto</th><th>Cant.</th><th>Precio unit.</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['prod_nombre']) ?></td>
                                <td><?= $item['cantidad'] ?></td>
                                <td>$<?= number_format($item['precio_unitario'], 2, ',', '.') ?></td>
                                <td><strong>$<?= number_format($item['subtotal'], 2, ',', '.') ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($p['notas']): ?>
                    <p style="margin-top:10px;font-size:13px;color:var(--gray-600)">📝 <?= htmlspecialchars($p['notas']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function toggle(id) {
    const det    = document.getElementById('det_'    + id);
    const flecha = document.getElementById('flecha_' + id);
    const open   = det.classList.toggle('abierto');
    flecha.textContent = open ? '▲' : '▼';
}
</script>
</body>
</html>
