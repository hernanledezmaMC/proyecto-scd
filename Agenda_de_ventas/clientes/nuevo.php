<?php
include '../config/database.php';
include '../auth/sesion.php';
verificar_login();
$pagina_actual = 'nuevo_cliente';
$error  = "";
$errores = [];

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
        $stmt = $pdo->prepare("INSERT INTO clientes (nombre, direccion, telefono, zona, notas)
                               VALUES (:nombre, :direccion, :telefono, :zona, :notas)");
        $stmt->execute([
            ':nombre'    => $nombre,
            ':direccion' => $direccion,
            ':telefono'  => $telefono,
            ':zona'      => $zona,
            ':notas'     => $notas,
        ]);
        header("Location: perfil.php?id=" . $pdo->lastInsertId());
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nuevo Cliente</title>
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
            <div class="page-title">Nuevo Cliente</div>
            <div class="page-subtitle">Completá los datos del cliente</div>
        </div>
        <a href="buscar.php" class="btn btn-secondary">← Volver</a>
    </div>

    <div class="card">
        <form method="POST" action="" id="formCliente" novalidate>

            <div class="form-group">
                <label>Nombre *</label>
                <input class="form-control <?= isset($errores['nombre']) ? 'campo-error' : '' ?>"
                       type="text" name="nombre" id="nombre"
                       placeholder="Ej: María García"
                       value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                <?php if (isset($errores['nombre'])): ?>
                    <span class="msg-error">⚠️ <?= $errores['nombre'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Teléfono</label>
                    <input class="form-control <?= isset($errores['telefono']) ? 'campo-error' : '' ?>"
                           type="text" name="telefono" id="telefono"
                           placeholder="Ej: 1155443322"
                           value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
                    <?php if (isset($errores['telefono'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['telefono'] ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Zona</label>
                    <input class="form-control" type="text" name="zona"
                           placeholder="Ej: Norte, Centro..."
                           value="<?= htmlspecialchars($_POST['zona'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Dirección</label>
                <input class="form-control" type="text" name="direccion"
                       placeholder="Ej: Av. San Martín 456"
                       value="<?= htmlspecialchars($_POST['direccion'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Notas</label>
                <textarea class="form-control" name="notas"
                          placeholder="Observaciones sobre el cliente..."><?= htmlspecialchars($_POST['notas'] ?? '') ?></textarea>
            </div>

            <div style="display:flex;gap:10px">
                <a href="buscar.php" class="btn btn-secondary btn-block">Cancelar</a>
                <button type="submit" class="btn btn-success btn-block">✅ Guardar Cliente</button>
            </div>

        </form>
    </div>
</div>

<script>
// Validación frontend — se ejecuta antes de enviar el formulario
document.getElementById('formCliente').addEventListener('submit', function(e) {
    let valido = true;

    // Limpiar errores anteriores
    document.querySelectorAll('.msg-error-js').forEach(el => el.remove());
    document.querySelectorAll('.campo-error').forEach(el => el.classList.remove('campo-error'));

    // Validar nombre
    const nombre = document.getElementById('nombre');
    if (nombre.value.trim() === '') {
        mostrarError(nombre, 'El nombre es obligatorio.');
        valido = false;
    } else if (nombre.value.trim().length < 2) {
        mostrarError(nombre, 'El nombre debe tener al menos 2 caracteres.');
        valido = false;
    }

    // Validar teléfono (solo si tiene valor)
    const telefono = document.getElementById('telefono');
    if (telefono.value.trim() !== '') {
        const soloNumeros = /^[0-9\s\+\-]{6,20}$/;
        if (!soloNumeros.test(telefono.value.trim())) {
            mostrarError(telefono, 'El teléfono solo puede contener números.');
            valido = false;
        }
    }

    // Si hay errores, no enviamos el formulario
    if (!valido) {
        e.preventDefault();
    }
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