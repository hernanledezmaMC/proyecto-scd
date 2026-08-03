<?php
$host = "localhost";
$usuario = "root";
$password = "";
$base = "agenda_ventas";

try {
    // PDO crea la conexión con opciones de seguridad
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $usuario,
        $password,
        [
            // Si hay un error SQL, lanza una excepción en lugar de fallar silenciosamente
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Los resultados vienen como arrays asociativos por defecto
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Desactiva emulación para mayor seguridad
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>