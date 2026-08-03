<?php
include '../config/database.php';
include '../auth/sesion.php';
verificar_admin();
$pagina_actual = 'productos';

$mensaje = $error = "";
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre']    ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $precio    = trim($_POST['precio']    ?? '');

    // Validación backend
    if ($nombre === '') {
        $errores['nombre'] = "El nombre es obligatorio.";
    } elseif (strlen($nombre) < 2) {
        $errores['nombre'] = "El nombre debe tener al menos 2 caracteres.";
    }

    if ($precio === '') {
        $errores['precio'] = "El precio es obligatorio.";
    } elseif (!is_numeric($precio) || (float)$precio <= 0) {
        $errores['precio'] = "El precio debe ser un número mayor a 0.";
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, categoria, precio)
                               VALUES (:nombre, :categoria, :precio)");
        $stmt->execute([
            ':nombre'    => $nombre,
            ':categoria' => $categoria,
            ':precio'    => (float)$precio,
        ]);
        $mensaje = "Producto agregado correctamente.";
    }
}

if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $pid = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("UPDATE productos SET activo = NOT activo WHERE id = :id");
    $stmt->execute([':id' => $pid]);
    header("Location: lista.php");
    exit;
}

// Paginación
$por_pagina = 10;
$pagina     = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$pagina     = max(1, $pagina);
$offset     = ($pagina - 1) * $por_pagina;
$busqueda   = trim($_GET['q'] ?? '');

if ($busqueda) {
    $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE nombre LIKE :q1 OR categoria LIKE :q2");
    $stmt_total->execute([':q1' => '%'.$busqueda.'%', ':q2' => '%'.$busqueda.'%']);
} else {
    $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM productos");
    $stmt_total->execute();
}
$total_registros = $stmt_total->fetchColumn();
$total_paginas   = ceil($total_registros / $por_pagina);

if ($busqueda) {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE nombre LIKE :q1 OR categoria LIKE :q2
                           ORDER BY categoria, nombre LIMIT :limite OFFSET :offset");
    $stmt->bindValue(':q1',     '%'.$busqueda.'%');
    $stmt->bindValue(':q2',     '%'.$busqueda.'%');
    $stmt->bindValue(':limite', $por_pagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,     PDO::PARAM_INT);
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT * FROM productos ORDER BY categoria, nombre
                           LIMIT :limite OFFSET :offset");
    $stmt->bindValue(':limite', $por_pagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,     PDO::PARAM_INT);
    $stmt->execute();
}
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
    <style>
        .campo-error { border-color: var(--danger) !important; }
        .msg-error { color: var(--danger); font-size: 12px; margin-top: 4px; display: block; }
        .paginacion { display:flex; justify-content:center; align-items:center; gap:6px; margin-top:20px; flex-wrap:wrap; }
        .paginacion a, .paginacion span { padding:7px 13px; border-radius:var(--radius-sm); font-size:14px; font-weight:600; text-decoration:none; border:1.5px solid var(--gray-200); color:var(--gray-600); background:var(--white); }
        .paginacion a:hover { background:var(--primary-light); border-color:var(--primary); color:var(--primary); text-decoration:none; }
        .paginacion span.activa { background:var(--primary); color:white; border-color:var(--primary); }
        .paginacion span.puntos { border:none; background:none; }
    </style>
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="page-title">Productos</div>
            <div class="page-subtitle"><?= $total_registros ?> producto(s) en total</div>
        </div>
    </div>

    <!-- Formulario agregar -->
    <div class="card">
        <div class="card-title">Agregar producto</div>
        <?php if ($mensaje): ?><div class="alert alert-success">✅ <?= $mensaje ?></div><?php endif; ?>
        <form method="POST" action="" id="formProducto" novalidate>
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input class="form-control <?= isset($errores['nombre']) ? 'campo-error' : '' ?>"
                           type="text" name="nombre" id="nombre"
                           placeholder="Ej: Coca Cola 2L"
                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                    <?php if (isset($errores['nombre'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['nombre'] ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Categoría</label>
                    <input class="form-control" type="text" name="categoria"
                           placeholder="Ej: Bebidas"
                           value="<?= htmlspecialchars($_POST['categoria'] ?? '') ?>">
                </div>
                <div class="form-group" style="max-width:160px">
                    <label>Precio *</label>
                    <input class="form-control <?= isset($errores['precio']) ? 'campo-error' : '' ?>"
                           type="number" name="precio" id="precio"
                           placeholder="0.00" step="0.01" min="0.01"
                           value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>">
                    <?php if (isset($errores['precio'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['precio'] ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group" style="max-width:120px;display:flex;flex-direction:column;justify-content:flex-end">
                    <label style="visibility:hidden">.</label>
                    <button type="submit" class="btn btn-primary">+ Agregar</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Lista -->
    <div class="card">
        <div class="card-title">Catálogo</div>
        <form class="search-bar" method="GET" action="" style="margin-bottom:20px">
            <input class="form-control" type="text" name="q"
                   placeholder="Buscar por nombre o categoría..."
                   value="<?= htmlspecialchars($busqueda) ?>">
            <button type="submit" class="btn btn-primary">🔍 Buscar</button>
            <?php if ($busqueda): ?>
                <a href="lista.php" class="btn btn-secondary">✕ Limpiar</a>
            <?php endif; ?>
        </form>

        <?php if (count($productos) === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <p><?= $busqueda ? 'No se encontraron productos para "'.$busqueda.'"' : 'No hay productos todavía.' ?></p>
            </div>
        <?php else: ?>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                    <tr style="<?= $p['activo'] ? '' : 'opacity:0.45' ?>">
                        <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
                        <td><?= htmlspecialchars($p['categoria'] ?: '—') ?></td>
                        <td>$<?= number_format($p['precio'], 2, ',', '.') ?></td>
                        <td>
                            <span class="badge badge-<?= $p['activo'] ? 'activo' : 'inactivo' ?>">
                                <?= $p['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <a href="lista.php?toggle=<?= $p['id'] ?>"
                               class="btn btn-sm <?= $p['activo'] ? 'btn-danger' : 'btn-success' ?>">
                                <?= $p['activo'] ? 'Desactivar' : 'Activar' ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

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

<script>
document.getElementById('formProducto').addEventListener('submit', function(e) {
    let valido = true;

    document.querySelectorAll('.msg-error-js').forEach(el => el.remove());
    document.querySelectorAll('.campo-error').forEach(el => el.classList.remove('campo-error'));

    const nombre = document.getElementById('nombre');
    if (nombre.value.trim() === '') {
        mostrarError(nombre, 'El nombre es obligatorio.');
        valido = false;
    } else if (nombre.value.trim().length < 2) {
        mostrarError(nombre, 'El nombre debe tener al menos 2 caracteres.');
        valido = false;
    }

    const precio = document.getElementById('precio');
    if (precio.value.trim() === '') {
        mostrarError(precio, 'El precio es obligatorio.');
        valido = false;
    } else if (isNaN(precio.value) || parseFloat(precio.value) <= 0) {
        mostrarError(precio, 'El precio debe ser mayor a 0.');
        valido = false;
    }

    if (!valido) e.preventDefault();
});

function mostrarError(campo, mensaje) {
    campo.classList.add('campo-error');
    const span = document.createElement('span');
    span.className = 'msg-error msg-error-js';
    span.textContent = '⚠️ ' + mensaje;
    campo.parentNode.appendChild(span);
}
</script>
</body>
</html>