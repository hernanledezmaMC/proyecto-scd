-<?php
session_start();

function verificar_login() {
    if (!isset($_SESSION['usuario_id'])) {
        $base = str_replace('\\', '/', dirname(dirname(__FILE__)));
        $ruta = str_replace($_SERVER['DOCUMENT_ROOT'], '', $base);
        header("Location: $ruta/auth/login.php");
        exit;
    }
}

function verificar_admin() {
    verificar_login();
    if ($_SESSION['usuario_rol'] !== 'admin') {
        $base = str_replace('\\', '/', dirname(dirname(__FILE__)));
        $ruta = str_replace($_SERVER['DOCUMENT_ROOT'], '', $base);
        header("Location: $ruta/index.php?error=sin_permiso");
        exit;
    }
}

function es_admin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}
?>