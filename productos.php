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
  <title>Tienda de Tintas</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
<h1>Tienda de Tintas</h1>

<div class="productos">
<?php
$resultado = $conexion->query("SELECT * FROM productos");
while ($p = $resultado->fetch_assoc()) {
?>
  <div class="card">
    <h3><?= $p['nombre'] ?></h3>
    <p>Marca: <?= $p['marca'] ?></p>
    <p>Color: <?= $p['color'] ?></p>
    <p class="precio">$<?= $p['precio'] ?></p>

    <form method="POST" action="agregar_carrito.php">
      <input type="hidden" name="id" value="<?= $p['id'] ?>">
      <input type="number" name="cantidad" min="1" value="1">
      <button>Agregar</button>
    </form>
  </div>
<?php } ?>
</div>

<p style="margin-top:20px;text-align:center;">
  <a href="carrito.php">🛒 Ver carrito</a>
</p>

</div>
</body>
</html>