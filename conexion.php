
<?php
$conexion = new mysqli("localhost", "root", "", "tienda_tintas");
if ($conexion->connect_error) {
    die("Error de conexión");
}
session_start();
?>