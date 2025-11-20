<?php
session_start();
require 'db.php';
function registerUser($conexion, $usuario, $password) {
    $usuario = strtoupper(trim($usuario));
    $lenpass = trim($password);
    $lenPass = strlen($lenpass);
    if (empty($usuario) || empty($password)) {
        return ['success' => false, 'message' => 'Todos los campos son obligatorios'];
    }
    if ($lenPass < 8) {
        return ['success' => false, 'message' => 'La contraseña debe tener al menos 8 caracteres'];
    }

    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'USUARIO EN USO, INTENTA CON OTRO'];
    }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, `password`, rol) VALUES (?, ?, 'user')");
    $stmt->bind_param("ss", $usuario, $hash);
    if ($stmt->execute()) {
        $stmt->close();
        $_SESSION['usuario'] = $usuario;
        $_SESSION['role'] = 'user';

        return ['success' => true, 'message' => 'Registro exitoso'];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Error en el registro'];
    }
}

if (!empty($_POST["btningresar"])) {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    if (!preg_match('/^[Vv][0-9]{8}$/', $usuario)) {
        echo '<div class="alert alert-danger">"Usuario inválido. Debe comenzar con "V" seguida de 8 dígitos."</div>';
    } 
    $result = registerUser($conexion, $usuario, $password);
    if ($result['success']) { 
        echo '<div class="alert alert-success">' . $result['message'] . '</div>';
        echo '<script>
                setTimeout(function(){
                    window.location.href = "../index.php";
                }, 3000);
            </script>';
        exit;;
    } else {
        echo '<div class="alert alert-danger">' . $result['message'] . '</div>';
    }
        
    
}
?>