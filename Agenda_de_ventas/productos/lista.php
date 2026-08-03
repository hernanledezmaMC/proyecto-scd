<?php
include '../config/database.php';
include '../auth/sesion.php';
verificar_admin();
$pagina_actual = 'productos';

$mensaje = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $precio    = (float)($_POST['precio'] ?? 0);

    if (!$nombre || $precio <= 0) {
        $error = "El nombre y el precio son obligatorios.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, categoria, precio) VALUES (:nombre, :categoria, :precio)");
        $stmt->execute([
            ':nombre'    => $nombre,
            ':categoria' => $categoria,
            ':precio'    => $precio,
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

$stmt = $pdo->prepare("SELECT * FROM productos ORDER BY categoria, nombre");
$stmt->execute();
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="page-title">Productos</div>
            <div class="page-subtitle">Administrá el catálogo de productos</div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Agregar producto</div>
        <?php if ($error):   ?><div class="alert alert-danger">⚠️ <?= $error ?></div><?php endif; ?>
        <?php if ($mensaje): ?><div class="alert alert-success">✅ <?= $mensaje ?></div><?php endif; ?>
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input class="form-control" type="text" name="nombre"
                           placeholder="Ej: Coca Cola 2L" required>
                </div>
                <div class="form-group">
                    <label>Categoría</label>
                    <input class="form-control" type="text" name="categoria"
                           placeholder="Ej: Bebidas">
                </div>
                <div class="form-group" style="max-width:160px">
                    <label>Precio *</label>
                    <input class="form-control" type="number" name="precio"
                           placeholder="0.00" step="0.01" min="0" required>
                </div>
                <div class="form-group" style="max-width:120px;display:flex;flex-direction:column;justify-content:flex-end">
                    <label style="visibility:hidden">.</label>
                    <button type="submit" class="btn btn-primary">+ Agregar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Catálogo</div>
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
    </div>
</div>
</body>
</html>