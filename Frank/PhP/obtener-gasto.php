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

    $stmt = $pdo->prepare("SELECT id, monto, pagado, forma_pago, descripcion, fecha_limite, categoria, autor, fecha_creacion 
                           FROM lista_gastos 
                           ORDER BY fecha_creacion DESC");
    $stmt->execute();

    $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error de conexión o consulta: " . $e->getMessage());
}
?>

