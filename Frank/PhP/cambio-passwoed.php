<?php
if (!empty($_POST["btningresar"])) {
    if (empty($_POST["contraseña-actual"]) || empty($_POST["contraseña-nueva"]) || empty($_POST["contraseña-nueva-2"])) {
        echo '<div class="alert alert-danger">Todos los campos son obligatorios</div>';
    } elseif ($_POST["contraseña-nueva"] !== $_POST["contraseña-nueva-2"]) {
        echo '<div class="alert alert-danger">La contraseña nueva y la confirmación no coinciden</div>';
    } else {
        $usuario = $_SESSION['usuario'];
        $contraseñaActual = isset($_POST["contraseña-actual"]) ? $_POST["contraseña-actual"] : "";
        $contraseñaNueva  = isset($_POST["contraseña-nueva"])  ? $_POST["contraseña-nueva"] : "";

        $stmt = $conexion->prepare("SELECT contraseña FROM usuarios WHERE usuario = ?");
        if (!$stmt) {
            die("Error en la consulta: " . $conexion->error);
        }
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $hashActual = $row['contraseña'];
            if (password_verify($contraseñaActual, $hashActual)) {
                $nuevoHash = password_hash($contraseñaNueva, PASSWORD_DEFAULT);
                $update = $conexion->prepare("UPDATE usuarios SET contraseña = ? WHERE usuario = ?");
                if (!$update) {
                    die("Error en la actualización: " . $conexion->error);
                }
                $update->bind_param("ss", $nuevoHash, $usuario);
                if ($update->execute()) {
                    echo '<div class="alert alert-success">Contraseña actualizada con éxito</div>';
                    exit;
                } else {
                    echo '<div class="alert alert-danger">Error al actualizar la contraseña</div>';
                }
                $update->close();
            } else {
                echo '<div class="alert alert-danger">La contraseña actual es incorrecta</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Error</div>';
        }
        $stmt->close();
    }
}
?>