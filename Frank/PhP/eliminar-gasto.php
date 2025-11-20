<?php
$host = "localhost";
$usuario = "root";
$contraseña = "";
$basedatos = "gastos";
$puerto = 3306;
try {
    $pdo = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$basedatos;charset=utf8mb4",
        $usuario,
        $contraseña,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM lista_gastos WHERE id = ?");
    $stmt->execute([$id]);

}

?>