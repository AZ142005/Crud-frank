<?php
$rol = $_SESSION["rol"];
if (!isset($_SESSION['usuario'])) {

    header("Location: login.php");
    exit;
}
?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../Estilos/MainStyles.css">
    <title>Complejo Educativo Pedro Pablo Paredes</title>
</head>
<nav class="navbar navbar-expand-md fixed-top">

		<div class="text-color navbar-collapse" id="navbarTogglerDemo01">
			<div class="navbar-nav mr-auto">
				<a class="nav-item text-color nav-link text-justify ml-3" href="../index.php">Inicio</a>
				<a class="nav-item text-color nav-link text-justify ml-3" href="../centro.php">Centro de Control</a>  
			</div>
			<?php 
			if ($rol === "admin") {
			?>
		<div class="dropdown">
			<button class = "opciones"><?php echo $_SESSION["usuario"]?> ↓</button>
			<div class="dropdown-options">
			
				<a href="/Paginas secundarias/perfil.php">Perfil</a>
				<a href="/php/cerrar-sesion.php">Cerrar Sesión</a>
			</div>
			</div>
			<?php
			} elseif ($rol === "user") {
			?>
			<div class="dropdown">
			<button class = "opciones"> <?php echo $_SESSION["usuario"]?> ↓</button>
			<div class="dropdown-options">
				<a href="/Paginas secundarias/perfil.php">Perfil</a>
				<a href="/php/cerrar-sesion.php">Cerrar Sesión</a>
			</div>
			</div>
			<?php
			} else {
			?>
			<div class="text-center justify-content-center">
				<a class="btn btn-outline-danger" href="./login.php">Inicia Sesión</a>
			</div>
			<?php
			} ?>
		</div>

	</nav>





	<?php
session_start();
require "db.php";

function isLoggedIn(): bool {
    return !empty($_SESSION["usuario"]) && !empty($_SESSION["rol"]);
}

function currentUser(): string {
    return htmlspecialchars($_SESSION["usuario"] ?? "", ENT_QUOTES, 'UTF-8');
}

function currentRole(): string {
    return $_SESSION["rol"] ?? "";
}
?>
<nav class="navbar navbar-expand-md fixed-top">
    <div class="bg-success">
        <img src="/Imagenes/escudo.png" class="imagen1" alt="Escudo">
    </div>

    <div class="collapse text-color navbar-collapse" id="navbarTogglerDemo01">
        <div class="navbar-nav mr-auto">
            <div class="offset-md-1 mr-auto text-center"></div>
            <a class="nav-item nav-link text-justify ml-3 hover-primary" href="../index.php">Inicio</a>
            <a class="nav-item nav-link text-justify ml-3 hover-primary" href="/Paginas secundarias/eventos-pub.php">Eventos</a>
            <a class="nav-link text-justify ml-3 hover-primary" href="/Paginas secundarias/instalaciones.php">
                Instalaciones
            </a>
        </div>

        <?php if (isLoggedIn()): ?>
            <div class="dropdown">
                <button class="opciones">
                    <?= currentUser(); ?> ↓
                </button>
                <div class="dropdown-options">
                    <a href="/Paginas secundarias/perfil.php">Perfil</a>
                    <a href="/php/cerrar-sesion.php">Cerrar Sesión</a>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center justify-content-center">
                <a class="btn btn-outline-danger" href="/Paginas secundarias/login.php">Inicia Sesión</a>
                <a class="btn btn-outline-danger" href="/Paginas secundarias/register.php">Regístrate</a>
            </div>
        <?php endif; ?>
    </div>
</nav>