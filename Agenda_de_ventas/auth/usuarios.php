<?php
include '../config/database.php';
include 'sesion.php';
verificar_admin();
$pagina_actual = 'usuarios';

$mensaje = $error = "";
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $nombre   = trim($_POST['nombre']   ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $rol      = $_POST['rol'] === 'admin' ? 'admin' : 'normal';

    // Validación backend
    if ($nombre === '') {
        $errores['nombre'] = "El nombre es obligatorio.";
    } elseif (strlen($nombre) < 2) {
        $errores['nombre'] = "El nombre debe tener al menos 2 caracteres.";
    }

    if ($email === '') {
        $errores['email'] = "El email es obligatorio.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = "El email no tiene un formato válido.";
    }

    if ($password === '') {
        $errores['password'] = "La contraseña es obligatoria.";
    } elseif (strlen($password) < 6) {
        $errores['password'] = "La contraseña debe tener al menos 6 caracteres.";
    }

    if (empty($errores)) {
        try {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol)
                                VALUES (:nombre, :email, :password, :rol)");
            $stmt->execute([
                ':nombre'   => $nombre,
                ':email'    => $email,
                ':password' => $hash,
                ':rol'      => $rol,
            ]);
            $mensaje = "Usuario creado correctamente.";
        } catch (PDOException $e) {
            $errores['email'] = "El email ya está registrado.";
        }
    }
}

if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    if ($uid !== (int)$_SESSION['usuario_id']) {
        $stmt = $pdo->prepare("UPDATE usuarios SET activo = NOT activo WHERE id = :id");
        $stmt->execute([':id' => $uid]);
    }
    header("Location: usuarios.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'cambiar_pass') {
    $uid      = (int)$_POST['usuario_id'];
    $password = trim($_POST['nueva_password'] ?? '');

    if (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
        $stmt->execute([':password' => $hash, ':id' => $uid]);
        $mensaje = "Contraseña actualizada correctamente.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM usuarios ORDER BY rol DESC, nombre ASC");
$stmt->execute();
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuarios</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
    <style>
        .campo-error { border-color: var(--danger) !important; }
        .msg-error { color: var(--danger); font-size: 12px; margin-top: 4px; display: block; }
    </style>
</head>
<body>
<?php include '../assets/navbar.php'; ?>

<div class="page-wrapper">
    <div class="page-header">
        <div>
            <div class="page-title">Gestión de Usuarios</div>
            <div class="page-subtitle">Administrá el acceso al sistema</div>
        </div>
    </div>

    <?php if ($error):   ?><div class="alert alert-danger">⚠️ <?= $error ?></div><?php endif; ?>
    <?php if ($mensaje): ?><div class="alert alert-success">✅ <?= $mensaje ?></div><?php endif; ?>

    <!-- Crear usuario -->
    <div class="card">
        <div class="card-title">Crear nuevo usuario</div>
        <form method="POST" action="" id="formUsuario" novalidate>
            <input type="hidden" name="accion" value="crear">
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input class="form-control <?= isset($errores['nombre']) ? 'campo-error' : '' ?>"
                           type="text" name="nombre" id="nombre"
                           placeholder="Nombre completo"
                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                    <?php if (isset($errores['nombre'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['nombre'] ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input class="form-control <?= isset($errores['email']) ? 'campo-error' : '' ?>"
                           type="email" name="email" id="email"
                           placeholder="email@ejemplo.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    <?php if (isset($errores['email'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['email'] ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Contraseña *</label>
                    <input class="form-control <?= isset($errores['password']) ? 'campo-error' : '' ?>"
                           type="password" name="password" id="password"
                           placeholder="Mínimo 6 caracteres">
                    <?php if (isset($errores['password'])): ?>
                        <span class="msg-error">⚠️ <?= $errores['password'] ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-group" style="max-width:130px">
                    <label>Rol</label>
                    <select class="form-control" name="rol">
                        <option value="normal">Normal</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group" style="max-width:120px;display:flex;flex-direction:column;justify-content:flex-end">
                    <label style="visibility:hidden">.</label>
                    <button type="submit" class="btn btn-primary">+ Crear</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Lista de usuarios -->
    <div class="card">
        <div class="card-title">Usuarios del sistema</div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($u['nombre']) ?></strong>
                            <?php if ($u['id'] == $_SESSION['usuario_id']): ?>
                                <span style="font-size:11px;color:var(--success)"> (vos)</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:var(--gray-600)"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="badge badge-<?= $u['rol'] ?>">
                                <?= $u['rol'] === 'admin' ? '⭐ Admin' : '👤 Normal' ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?= $u['activo'] ? 'activo' : 'inactivo' ?>">
                                <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td style="display:flex;gap:6px;flex-wrap:wrap">
                            <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                                <a href="usuarios.php?toggle=<?= $u['id'] ?>"
                                   class="btn btn-sm <?= $u['activo'] ? 'btn-danger' : 'btn-success' ?>">
                                    <?= $u['activo'] ? 'Desactivar' : 'Activar' ?>
                                </a>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-secondary"
                                onclick="abrirModal(<?= $u['id'] ?>, '<?= htmlspecialchars($u['nombre']) ?>')">
                                🔑 Contraseña
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal cambio de contraseña -->
<div class="modal-overlay" id="modal">
    <div class="modal">
        <h3>🔑 Cambiar contraseña</h3>
        <p id="modal-nombre" style="color:var(--gray-600);margin-bottom:16px;font-size:14px"></p>
        <form method="POST" action="" id="formPass" novalidate>
            <input type="hidden" name="accion" value="cambiar_pass">
            <input type="hidden" name="usuario_id" id="modal-id">
            <div class="form-group">
                <label>Nueva contraseña *</label>
                <input class="form-control" type="password" name="nueva_password"
                       id="nueva_password" placeholder="Mínimo 6 caracteres">
                <span class="msg-error" id="error-pass" style="display:none"></span>
            </div>
            <div style="display:flex;gap:10px">
                <button type="button" class="btn btn-secondary btn-block" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-success btn-block">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
// Validación formulario crear usuario
document.getElementById('formUsuario').addEventListener('submit', function(e) {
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

    const email = document.getElementById('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email.value.trim() === '') {
        mostrarError(email, 'El email es obligatorio.');
        valido = false;
    } else if (!emailRegex.test(email.value.trim())) {
        mostrarError(email, 'El email no tiene un formato válido.');
        valido = false;
    }

    const password = document.getElementById('password');
    if (password.value.trim() === '') {
        mostrarError(password, 'La contraseña es obligatoria.');
        valido = false;
    } else if (password.value.trim().length < 6) {
        mostrarError(password, 'La contraseña debe tener al menos 6 caracteres.');
        valido = false;
    }

    if (!valido) e.preventDefault();
});

// Validación modal cambio de contraseña
document.getElementById('formPass').addEventListener('submit', function(e) {
    const pass = document.getElementById('nueva_password');
    const errorSpan = document.getElementById('error-pass');

    if (pass.value.trim().length < 6) {
        errorSpan.textContent = '⚠️ La contraseña debe tener al menos 6 caracteres.';
        errorSpan.style.display = 'block';
        pass.classList.add('campo-error');
        e.preventDefault();
    } else {
        errorSpan.style.display = 'none';
        pass.classList.remove('campo-error');
    }
});

function mostrarError(campo, mensaje) {
    campo.classList.add('campo-error');
    const span = document.createElement('span');
    span.className = 'msg-error msg-error-js';
    span.textContent = '⚠️ ' + mensaje;
    campo.parentNode.appendChild(span);
}

function abrirModal(id, nombre) {
    document.getElementById('modal-id').value = id;
    document.getElementById('modal-nombre').textContent = 'Usuario: ' + nombre;
    document.getElementById('nueva_password').value = '';
    document.getElementById('error-pass').style.display = 'none';
    document.getElementById('modal').classList.add('visible');
}

function cerrarModal() {
    document.getElementById('modal').classList.remove('visible');
}
</script>
</body>
</html> 