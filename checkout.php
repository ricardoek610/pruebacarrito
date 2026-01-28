<?php
include 'conexion.php';

if (!isset($_SESSION['logueado'])) {
  header("Location: login.php");
  exit;
}

if (empty($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
  die("No hay productos en el carrito");
}

$stmt = $conexion->prepare(
  "UPDATE productos 
   SET stock = stock - ? 
   WHERE id = ? AND stock >= ?"
);

foreach ($_SESSION['carrito'] as $id => $cantidad) {

  // ✅ VALIDACIONES CLAVE
  if (!is_numeric($id) || $cantidad <= 0) {
    continue;
  }

  $stmt->bind_param("iii", $cantidad, $id, $cantidad);
  $stmt->execute();
}

// Vaciar carrito
unset($_SESSION['carrito']);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Compra realizada</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
  <div class="card" style="text-align:center;">
    <h2>Compra realizada con éxito ✅</h2>
    <p style="margin:15px 0;">Gracias por tu compra</p>
    <a href="productos.php">Volver a la tienda</a>
  </div>
</div>

</body>
</html>