<?php
session_start();
session_destroy();
header("Location: /Agenda_de_ventas/auth/login.php");
exit;
?>