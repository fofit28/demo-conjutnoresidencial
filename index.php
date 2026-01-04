<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        isset($_POST["usuario"]) &&
        isset($_POST["password"]) &&
        isset($_POST["rol"])
    ) {

        $usuario = $_POST["usuario"];
        $password = $_POST["password"];
        $rol = $_POST["rol"];

        $stmt = $conn->prepare(
            "SELECT * FROM usuarios WHERE usuario = ? AND rol = ?"
        );
        $stmt->bind_param("ss", $usuario, $rol);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $row = $resultado->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                $_SESSION["usuario"] = $usuario;
                $_SESSION["rol"] = $rol;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "❌ Contraseña incorrecta";
            }
        } else {
            $error = "❌ Usuario no registrado";
        }

    } else {
        $error = "❌ Datos incompletos"; 
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">


</head>
<body>

<div>
    <h1> CONJUNTO RESIDENCIAL LYLA ETP1 </h1>

</div>

<h2 name="titulo-ingreso">Ingreso al Sistema</h2>

<form method="POST">
  <input type="text" name="usuario" placeholder="Usuario" required>
  <input type="password" name="password" placeholder="Contraseña" required>

  <select name="rol" required>
    <option value="">Seleccione rol</option>
    <option>Administrador</option>
    <option>Seguridad</option>
    <option>Residente</option>
  </select>

  <button type="submit">Ingresar</button>
  <a href="registro.php" class="btn">Registrarse</a>
</form>

<p style="color:red"><?= $error ?></p>

</body>
</html>
