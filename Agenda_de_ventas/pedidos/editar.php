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

$error = $mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $zona      = trim($_POST['zona'] ?? '');
    $notas     = trim($_POST['notas'] ?? '');

    if ($nombre === "") {
        $error = "El nombre es obligatorio.";
    } else {
        $stmt = $pdo->prepare("UPDATE clientes SET nombre=:nombre, direccion=:direccion,
                               telefono=:telefono, zona=:zona, notas=:notas WHERE id=:id");
        $stmt->execute([
            ':nombre'    => $nombre,
            ':direccion' => $direccion,
            ':telefono'  => $telefono,
            ':zona'      => $zona,
            ':notas'     => $notas,
            ':id'        => $id,
        ]);
        $cliente = array_merge($cliente, $_POST);
        $mensaje = "Cliente actualizado correctamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper" style="max-width:600px">
    <div class="page-header">
        <div>
            <div class="page-title">Editar Cliente</div>
            <div class="page-subtitle"><?= htmlspecialchars($cliente['nombre']) ?></div>
        </div>
        <a href="perfil.php?id=<?= $id ?>" class="btn btn-secondary">← Volver</a>
    </div>

    <div class="card">
        <?php if ($error):   ?><div class="alert alert-danger">⚠️ <?= $error ?></div><?php endif; ?>
        <?php if ($mensaje): ?><div class="alert alert-success">✅ <?= $mensaje ?></div><?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nombre *</label>
                <input class="form-control" type="text" name="nombre" required
                       value="<?= htmlspecialchars($cliente['nombre']) ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Teléfono</label>
                    <input class="form-control" type="text" name="telefono"
                           value="<?= htmlspecialchars($cliente['telefono']) ?>">
                </div>
                <div class="form-group">
                    <label>Zona</label>
                    <input class="form-control" type="text" name="zona"
                           value="<?= htmlspecialchars($cliente['zona']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Dirección</label>
                <input class="form-control" type="text" name="direccion"
                       value="<?= htmlspecialchars($cliente['direccion']) ?>">
            </div>
            <div class="form-group">
                <label>Notas</label>
                <textarea class="form-control" name="notas"><?= htmlspecialchars($cliente['notas']) ?></textarea>
            </div>
            <div style="display:flex;gap:10px">
                <a href="perfil.php?id=<?= $id ?>" class="btn btn-secondary btn-block">Cancelar</a>
                <button type="submit" class="btn btn-success btn-block">💾 Guardar cambios</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>