<?php
session_start();
require 'db.php';

if (!empty($_POST["btningresar"])) {
    if (empty($_POST["usuario"]) || empty($_POST["password"])) {
        echo '<div class="alert alert-danger">Todos los campos son obligatorios</div>';
    } 
    $usuario = strtoupper(trim($_POST["usuario"]));
    $password = trim($_POST["password"]);

    $stmt = $conexion->prepare("SELECT id, usuario, `password`, rol FROM usuarios WHERE usuario = ?");
    if (!$stmt) {
        die("Error en la consulta: " . $conexion->error);
    }

    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol'] = $row['rol'];
            echo '<div class="alert alert-success">"Ingreso Exitoso"</div>';
            echo '<script>
                setTimeout(function(){
                    window.location.href = "../index.php";
                }, 3000);
                </script>';
            exit;
        } else {
            echo '<div class="alert alert-danger">Contraseña incorrecta</div>';
        }
    } else {
        echo '<div class="alert alert-danger">Usuario no encontrado</div>';
    }

    $stmt->close();
    
}
?>


