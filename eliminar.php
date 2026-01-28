
<?php
include 'conexion.php';

if (!isset($_SESSION['logueado'])) {
  header("Location: login.php");
  exit;
}
?>

<?php
unset($_SESSION['carrito'][$_GET['id']]);
header("Location: carrito.php");