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

$id = $_GET['id'] ?? null;
$gasto = [
    'monto' => '',
    'pagado' => '',
    'forma_pago' => '',
    'descripcion' => '',
    'fecha_limite' => '',
    'categoria' => '',
    'autor' => ''
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM lista_gastos WHERE id = ?");
    $stmt->execute([$id]);
    $gasto = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$gasto) {
        die("Gasto no encontrado.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto        = trim($_POST['monto'] ?? '');
    $pagado       = $_POST['pagado'] ?? '';
    $forma_pago   = trim($_POST['forma_pago'] ?? '');
    $descripcion  = trim($_POST['descripcion'] ?? '');
    $fecha_limite = $_POST['fecha_limite'] ?? '';
    $categoria    = trim($_POST['categoria'] ?? '');
    $autor        = trim($_SESSION['usuario'] ?? '');

    if ($monto === '' || !is_numeric($monto) || $monto <= 0) {
        $error = "El monto debe ser un número mayor a 0.";
    } elseif (!in_array($pagado, ['si','no'])) {
        $error = "Valor de 'pagado' inválido.";
    } elseif ($forma_pago === '' || $descripcion === '' || $fecha_limite === '' || $categoria === '') {
        $error = "Todos los campos son obligatorios.";
    } else {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE lista_gastos 
                                   SET monto=?, pagado=?, forma_pago=?, descripcion=?, fecha_limite=?, categoria=?, autor=? 
                                   WHERE id=?");
            $stmt->execute([$monto, $pagado, $forma_pago, $descripcion, $fecha_limite, $categoria, $autor, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO lista_gastos 
                                   (monto, pagado, forma_pago, descripcion, fecha_limite, categoria, autor, fecha_creacion) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$monto, $pagado, $forma_pago, $descripcion, $fecha_limite, $categoria, $autor]);
        }
            echo '<div class="alert alert-success">Pago Registrado Exitosamente</div>';
            echo '<script>
                setTimeout(function(){
                    window.location.href = "../index.php";
                }, 3000);
                </script>';
            exit;
    }
}
?>

