<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: /Agenda_de_ventas/index.php");
    exit;
}

include '../config/database.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = "Completá todos los campos.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND activo = 1");
        $stmt->execute([':email' => $email]);
        $u = $stmt->fetch();

        if (!$u) {
            $error = "Email o contraseña incorrectos.";
        } elseif (password_verify($password, $u['password'])) {
            $_SESSION['usuario_id']     = $u['id'];
            $_SESSION['usuario_nombre'] = $u['nombre'];
            $_SESSION['usuario_rol']    = $u['rol'];
            header("Location: /Agenda_de_ventas/index.php");
            exit;
        } else {
            $error = "Email o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #1e429f 0%, #1a56db 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-wrapper { width: 100%; max-width: 420px; }
        .login-logo { text-align: center; margin-bottom: 28px; color: white; }
        .login-logo h1 { font-size: 26px; font-weight: 800; margin-bottom: 4px; }
        .login-logo p  { font-size: 14px; opacity: 0.8; }
        .login-card {
            background: white; border-radius: 14px;
            padding: 36px; box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }
        .login-card h2 { font-size: 20px; font-weight: 700; color: #1f2937; margin-bottom: 22px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #4b5563;
                margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.4px; }
        input { width: 100%; padding: 11px 14px; border: 1.5px solid #e5e7eb;
                border-radius: 7px; font-size: 15px; color: #1f2937;
                margin-bottom: 18px; font-family: inherit; }
        input:focus { outline: none; border-color: #1a56db; }
        .btn-login { width: 100%; padding: 13px; background: #1a56db; color: white;
                     border: none; border-radius: 7px; font-size: 16px; font-weight: 700;
                     cursor: pointer; font-family: inherit; }
        .btn-login:hover { background: #1e429f; }
        .alert-danger { background: #fde8e8; color: #9b1c1c; border-left: 4px solid #c81e1e;
                        padding: 11px 14px; border-radius: 6px; font-size: 14px; margin-bottom: 18px; }
        .login-footer { text-align: center; margin-top: 20px; color: rgba(255,255,255,0.65); font-size: 13px; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-logo">
        <h1>📋 Agenda de Ventas</h1>
        <p>Sistema de gestión de clientes y pedidos</p>
    </div>
    <div class="login-card">
        <h2>Iniciar sesión</h2>
        <?php if ($error): ?>
            <div class="alert-danger">⚠️ <?= $error ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Email</label>
            <input type="email" name="email" placeholder="tu@email.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••••" required>
            <button type="submit" class="btn-login">Ingresar →</button>
        </form>
    </div>
    <div class="login-footer">© <?= date('Y') ?> Agenda de Ventas</div>
</div>
</body>
</html>