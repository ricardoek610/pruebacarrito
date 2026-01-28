<?php
include 'conexion.php';

if (!isset($_SESSION['logueado'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Carrito</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
<h2>Tu carrito</h2>

<div class="carrito">

<?php
$total = 0;

if (!empty($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {

  foreach ($_SESSION['carrito'] as $id => $cant) {

    // ✅ VALIDACIÓN CLAVE
    if (!is_numeric($id) || $cant <= 0) {
      continue;
    }

    $stmt = $conexion->prepare("SELECT nombre, precio FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($producto = $resultado->fetch_assoc()) {
      $sub = $producto['precio'] * $cant;
      $total += $sub;
      ?>
      <div class="item">
        <span><?= $producto['nombre'] ?> x<?= $cant ?></span>
        <span>
          $<?= $sub ?>
          <a class="eliminar" href="eliminar.php?id=<?= $id ?>">✖</a>
        </span>
      </div>
      <?php
    }
  }

} else {
  echo "<p>Carrito vacío</p>";
}
?>

<div class="total">Total: $<?= $total ?></div>
</div>

<p style="text-align:center;margin-top:20px;">
  <a href="productos.php">Seguir comprando</a> |
  <a href="checkout.php">Finalizar compra</a>
</p>

</div>
</body>
</html>