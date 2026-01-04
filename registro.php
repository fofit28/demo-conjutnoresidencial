<?php
include "db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $usuario = $_POST["usuario"];
  $rol = $_POST["rol"];
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

  // Validar que el usuario no exista
  $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
  $stmt->bind_param("s", $usuario);
  $stmt->execute();
  $resultado = $stmt->get_result();

  if ($resultado->num_rows > 0) {
    $mensaje = "❌ El usuario ya existe";
  } else {
    $stmt = $conn->prepare(
      "INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $usuario, $password, $rol);
    $stmt->execute();
    $mensaje = "✅ Usuario registrado correctamente";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Registro de Usuario</h2>

<form method="POST">
  <input type="text" name="usuario" placeholder="Usuario" required>

  <input type="password" name="password" placeholder="Contraseña" required>

  <select name="rol" required>
    <option value="">Seleccione rol</option>
    <option>Administrador</option>
    <option>Seguridad</option>
    <option>Residente</option>
  </select>

  <button type="submit">Registrar</button>
</form>

<p><?= $mensaje ?></p>

<a href="index.php" class="btn-logout">Volver al login</a>

</body>
</html>
