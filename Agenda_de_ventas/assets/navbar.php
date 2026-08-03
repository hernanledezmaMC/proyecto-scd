<?php
$pagina_actual = $pagina_actual ?? '';
?>
<nav class="navbar">
    <a class="navbar-brand" href="/Agenda_de_ventas/index.php">
        📋 Agenda de Ventas
    </a>

    <button class="navbar-toggle" onclick="toggleMenu()" aria-label="Menú">
        <span></span><span></span><span></span>
    </button>

    <div class="navbar-menu" id="navMenu">
        <a href="/Agenda_de_ventas/clientes/buscar.php"
           class="<?= $pagina_actual === 'buscar' ? 'activo' : '' ?>">
            🔍 Buscar
        </a>
        <a href="/Agenda_de_ventas/clientes/nuevo.php"
           class="<?= $pagina_actual === 'nuevo_cliente' ? 'activo' : '' ?>">
            👤 Nuevo cliente
        </a>
        <a href="/Agenda_de_ventas/pedidos/lista.php"
           class="<?= $pagina_actual === 'pedidos' ? 'activo' : '' ?>">
            📦 Pedidos
        </a>
        <?php if (es_admin()): ?>
        <a href="/Agenda_de_ventas/productos/lista.php"
           class="<?= $pagina_actual === 'productos' ? 'activo' : '' ?>">
            🛒 Productos
        </a>
        <a href="/Agenda_de_ventas/auth/usuarios.php"
           class="<?= $pagina_actual === 'usuarios' ? 'activo' : '' ?>">
            👥 Usuarios
        </a>
        <?php endif; ?>
    </div>

    <div class="navbar-right">
        <div class="navbar-user">
            <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
            <span class="badge-rol <?= $_SESSION['usuario_rol'] === 'admin' ? 'admin' : '' ?>">
                <?= $_SESSION['usuario_rol'] === 'admin' ? '⭐ Admin' : 'Normal' ?>
            </span>
        </div>
        <a href="/Agenda_de_ventas/auth/logout.php" class="btn btn-sm btn-danger">Salir</a>
    </div>
</nav>

<script>
function toggleMenu() {
    document.getElementById('navMenu').classList.toggle('open');
}
</script>
