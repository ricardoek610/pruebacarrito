<?php
session_start();

/* Login de prueba */
$_SESSION['logueado'] = true;
$_SESSION['usuario'] = "Invitado";

header("Location: productos.php");