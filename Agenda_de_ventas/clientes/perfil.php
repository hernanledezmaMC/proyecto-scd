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

$stmt2 = $pdo->prepare("SELECT * FROM pedidos WHERE cliente_id = :id ORDER BY fecha DESC LIMIT 5");
$stmt2->execute([':id' => $id]);
$pedidos = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfil — <?= htmlspecialchars($cliente['nombre']) ?></title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="page-title">👤 <?= htmlspecialchars($cliente['nombre']) ?></div>
            <div class="page-subtitle">Perfil del cliente</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="../pedidos/nuevo.php?cliente_id=<?= $id ?>" class="btn btn-success">+ Nuevo Pedido</a>
            <a href="historial.php?id=<?= $id ?>"                class="btn btn-primary">📋 Historial</a>
            <a href="editar.php?id=<?= $id ?>"                   class="btn btn-warning">✏️ Editar</a>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Datos del cliente</div>
        <div class="profile-grid">
            <div class="profile-item">
                <label>📞 Teléfono</label>
                <span><?= htmlspecialchars($cliente['telefono'] ?: 'No registrado') ?></span>
            </div>
            <div class="profile-item">
                <label>📍 Zona</label>
                <span><?= htmlspecialchars($cliente['zona'] ?: 'No registrada') ?></span>
            </div>
            <div class="profile-item">
                <label>🏠 Dirección</label>
                <span><?= htmlspecialchars($cliente['direccion'] ?: 'No registrada') ?></span>
            </div>
            <?php if ($cliente['notas']): ?>
            <div class="profile-item">
                <label>📝 Notas</label>
                <span><?= htmlspecialchars($cliente['notas']) ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Últimos pedidos</div>
        <?php if (count($pedidos) === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Este cliente no tiene pedidos aún.</p>
                <a href="../pedidos/nuevo.php?cliente_id=<?= $id ?>" class="btn btn-success">+ Crear primer pedido</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($p['fecha'])) ?></td>
                            <td><span class="badge badge-<?= $p['estado'] ?>"><?= ucfirst($p['estado']) ?></span></td>
                            <td><strong>$<?= number_format($p['total'], 2, ',', '.') ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div style="margin-top:14px">
                <a href="historial.php?id=<?= $id ?>" class="btn btn-outline btn-sm">Ver historial completo →</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
