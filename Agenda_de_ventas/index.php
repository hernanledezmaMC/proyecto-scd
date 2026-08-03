<?php
include 'config/database.php';
include 'auth/sesion.php';
verificar_login();
$pagina_actual = 'inicio';
$sin_permiso = isset($_GET['error']) && $_GET['error'] === 'sin_permiso';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agenda de Ventas</title>
    <link rel="stylesheet" href="/Agenda_de_ventas/assets/style.css">
    <style>
        .welcome-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-top: 8px;
        }
        .welcome-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            padding: 28px 20px;
            text-align: center;
            text-decoration: none;
            color: var(--gray-800);
            box-shadow: var(--shadow-sm);
            transition: transform 0.15s, box-shadow 0.15s, border-color 0.15s;
        }
        .welcome-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            text-decoration: none;
            border-color: var(--primary);
        }
        .welcome-card .icon  { font-size: 38px; display: block; margin-bottom: 10px; }
        .welcome-card .label { font-size: 15px; font-weight: 600; color: var(--gray-800); }
        .welcome-card.admin-only { border-top: 3px solid var(--primary); }
    </style>
</head>
<body>
<?php include 'assets/navbar.php'; ?>

<div class="page-wrapper">

    <?php if ($sin_permiso): ?>
        <div class="alert alert-danger">⚠️ No tenés permiso para acceder a esa sección.</div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <div class="page-title">Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?> 👋</div>
            <div class="page-subtitle">¿Qué querés hacer hoy?</div>
        </div>
    </div>

    <div class="welcome-grid">
        <a class="welcome-card" href="clientes/buscar.php">
            <span class="icon">🔍</span>
            <span class="label">Buscar Cliente</span>
        </a>
        <a class="welcome-card" href="clientes/nuevo.php">
            <span class="icon">👤</span>
            <span class="label">Nuevo Cliente</span>
        </a>
        <a class="welcome-card" href="pedidos/lista.php">
            <span class="icon">📦</span>
            <span class="label">Pedidos</span>
        </a>
        <?php if (es_admin()): ?>
        <a class="welcome-card admin-only" href="productos/lista.php">
            <span class="icon">🛒</span>
            <span class="label">Productos</span>
        </a>
        <a class="welcome-card admin-only" href="auth/usuarios.php">
            <span class="icon">👥</span>
            <span class="label">Usuarios</span>
        </a>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
