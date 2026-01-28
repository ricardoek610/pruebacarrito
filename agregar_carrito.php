<?php
include 'conexion.php';

if (!isset($_SESSION['logueado'])) {
  header("Location: login.php");
  exit;
}
?>
<?php
include 'conexion.php';

$id = $_POST['id'];
$cantidad = $_POST['cantidad'];

if (!isset($_SESSION['carrito'])) {
  $_SESSION['carrito'] = [];
}

$_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + $cantidad;

header("Location: productos.php");