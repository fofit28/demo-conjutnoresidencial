<?php
session_start();
include "db.php";

if (!isset($_SESSION["usuario"])) {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Panel</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Bienvenido <?= $_SESSION["usuario"] ?> (<?= $_SESSION["rol"] ?>)</h2>
<a href="logout.php" class="btn-logout">Cerrar sesión</a>

<h3>Registro de Visitantes</h3>

<form action="registrar.php" method="POST">
  <input type="text" name="nombre" placeholder="Nombre visitante" required>
  <input type="text" name="documento" placeholder="Documento" required>
  <input type="text" name="Torre" placeholder="Torre" required>
  <input type="text" name="Apto" placeholder="Apto" required>
  <input type="text" name="Vehiculo" placeholder="Carro/Moto" required>
  <input type="text" name="placa" placeholder="Placa">
  <button type="submit">Registrar</button>
</form>

<h3>Entradas Registradas</h3>

<table border="1">
<tr>
  <th>Nombre</th>
  <th>Documento</th>
  <th>Torre</th>
  <th>Apartamento</th>
  <th>Vehiculo</th>
  <th>Placa</th>
  <th>Hora Ingreso</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM visitantes");
while ($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['nombre']}</td>
    <td>{$row['documento']}</td>
    <td>{$row['Torre']}</td>
    <td>{$row['apto']}</td>
    <td>{$row['Vehiculo']}</td>
    <td>{$row['placa']}</td>
    <td>{$row['hora_ingreso']}</td>
  </tr>";
}
?>

</table>

</body>
</html>