<?php
$host = "localhost";
$usuario = "root";
$contraseña = "";
$basedatos = "gastos";
$puerto = 3306;
$conexion = mysqli_connect($host, $usuario, $contraseña, $basedatos, $puerto);
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>