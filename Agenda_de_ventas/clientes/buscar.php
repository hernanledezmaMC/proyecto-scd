<?php
include '../config/database.php';
include '../auth/sesion.php';
verificar_login();
$pagina_actual = 'buscar';

// Paginación
$por_pagina = 10;
$pagina     = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$pagina     = max(1, $pagina);
$offset     = ($pagina - 1) * $por_pagina;
$busqueda   = trim($_GET['q'] ?? '');

// Total de registros
if ($busqueda) {
    $stmt_total = $pdo->prepare("
        SELECT COUNT(*) FROM clientes
        WHERE nombre LIKE :q1 OR zona LIKE :q2
    ");
    $stmt_total->execute([':q1' => '%'.$busqueda.'%', ':q2' => '%'.$busqueda.'%']);
} else {
    $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM clientes");
    $stmt_total->execute();
}
$total_registros = $stmt_total->fetchColumn();
$total_paginas   = ceil($total_registros / $por_pagina);

// Traemos clientes de la página actual
if ($busqueda) {
    $stmt = $pdo->prepare("
        SELECT * FROM clientes
        WHERE nombre LIKE :q1 OR zona LIKE :q2
        ORDER BY nombre ASC
        LIMIT :limite OFFSET :offset
    ");
    $stmt->bindValue(':q1',     '%'.$busqueda.'%');
    $stmt->bindValue(':q2',     '%'.$busqueda.'%');
    $stmt->bindValue(':limite', $por_pagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,     PDO::PARAM_INT);
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("
        SELECT * FROM clientes
        ORDER BY nombre ASC
        LIMIT :limite OFFSET :offset
    ");
    $stmt->bindValue(':limite', $por_pagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,     PDO::PARAM_INT);
    $stmt->execute();
}
$clientes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buscar Cliente</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
    <style>
        .paginacion {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .paginacion a, .paginacion span {
            padding: 7px 13px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid var(--gray-200);
            color: var(--gray-600);
            background: var(--white);
        }
        .paginacion a:hover { background: var(--primary-light); border-color: var(--primary); color: var(--primary); text-decoration: none; }
        .paginacion span.activa { background: var(--primary); color: white; border-color: var(--primary); }
        .paginacion span.puntos { border: none; background: none; }
    </style>
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="page-title">Clientes</div>
            <div class="page-subtitle"><?= $total_registros ?> cliente(s) registrado(s)</div>
        </div>
        <a href="nuevo.php" class="btn btn-primary">+ Nuevo cliente</a>
    </div>

    <div class="card">
        <!-- Buscador -->
        <form class="search-bar" method="GET" action="">
            <input class="form-control" type="text" name="q"
                   placeholder="Buscar por nombre o zona..."
                   value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit" class="btn btn-primary">🔍 Buscar</button>
            <?php if ($busqueda): ?>
                <a href="buscar.php" class="btn btn-secondary">✕ Limpiar</a>
            <?php endif; ?>
        </form>

        <?php if (count($clientes) === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">👤</div>
                <p><?= $busqueda ? 'No se encontraron clientes para "'.$busqueda.'"' : 'No hay clientes registrados todavía.' ?></p>
                <a href="nuevo.php" class="btn btn-primary">+ Crear cliente nuevo</a>
            </div>
        <?php else: ?>
            <?php if ($busqueda): ?>
                <p style="font-size:13px;color:var(--gray-400);margin-bottom:12px">
                    <?= $total_registros ?> resultado(s) para "<?= htmlspecialchars($busqueda) ?>"
                </p>
            <?php endif; ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Zona</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['nombre']) ?></strong></td>
                            <td><?= htmlspecialchars($c['telefono'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($c['zona'] ?: '—') ?></td>
                            <td>
                                <a href="perfil.php?id=<?= $c['id'] ?>" class="btn btn-outline btn-sm">
                                    Ver perfil →
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <?php if ($total_paginas > 1): ?>
            <div class="paginacion">
                <?php if ($pagina > 1): ?>
                    <a href="?pagina=<?= $pagina-1 ?>&q=<?= urlencode($busqueda) ?>">← Anterior</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <?php if ($i == $pagina): ?>
                        <span class="activa"><?= $i ?></span>
                    <?php elseif ($i == 1 || $i == $total_paginas || abs($i - $pagina) <= 2): ?>
                        <a href="?pagina=<?= $i ?>&q=<?= urlencode($busqueda) ?>"><?= $i ?></a>
                    <?php elseif (abs($i - $pagina) == 3): ?>
                        <span class="puntos">...</span>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pagina < $total_paginas): ?>
                    <a href="?pagina=<?= $pagina+1 ?>&q=<?= urlencode($busqueda) ?>">Siguiente →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>