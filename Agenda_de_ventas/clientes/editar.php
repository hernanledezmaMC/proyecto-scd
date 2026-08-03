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

$errores = [];
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre']    ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono  = trim($_POST['telefono']  ?? '');
    $zona      = trim($_POST['zona']      ?? '');
    $notas     = trim($_POST['notas']     ?? '');

    // Validación backend
    if ($nombre === '') {
        $errores['nombre'] = "El nombre es obligatorio.";
    } elseif (strlen($nombre) < 2) {
        $errores['nombre'] = "El nombre debe tener al menos 2 caracteres.";
    }

    if ($telefono !== '' && !preg_match('/^[0-9\s\+\-]{6,20}$/', $telefono)) {
        $errores['telefono'] = "El teléfono solo puede contener números.";
    }

    if (empty($errores)) {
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
    <style>
        .campo-error { border-color: var(--danger) !important; }
        .msg-error { color: var(--danger); font-size: 12px; margin-top: 4px; display: block; }
    </style>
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
        <?php if ($mensaje): ?>
            <div class="alert alert-success">✅ <?= $mensaje ?></div>
        <?php endif; ?>

        <form method="POST" action="" id="formEditar" novalidate>

            <div class="form-group">
                <label>Nombre *</label>
                <input class="form-control <?= isset($errores['nombre']) ? 'campo-error' : '' ?>"
                       type="text" name="nombre" id="nombre" required
                       value="<?= htmlspecialchars($cliente['nombre']) ?>">
                <?php if (isset($errores['nombre'])): ?>
                    <span class="msg-error">⚠️ <?= $errores['nombre'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Teléfono</label>
                    <input class="form-control <?= isset($errores['telefono']) ? 'campo-error' : '' ?>"
                           type="text" name="telefono" id="telefono"
                           value="<?= htmlspecialchars($cliente['telefono']) ?>">
                    <?php if (isset($errores['telefono'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['telefono'] ?></span>
                    <?php endif; ?>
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

<script>
document.getElementById('formEditar').addEventListener('submit', function(e) {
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

    const telefono = document.getElementById('telefono');
    if (telefono.value.trim() !== '') {
        const soloNumeros = /^[0-9\s\+\-]{6,20}$/;
        if (!soloNumeros.test(telefono.value.trim())) {
            mostrarError(telefono, 'El teléfono solo puede contener números.');
            valido = false;
        }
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