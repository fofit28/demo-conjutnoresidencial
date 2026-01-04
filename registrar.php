<?php
include "db.php";

$nombre = $_POST["nombre"];
$documento = $_POST["documento"];
$Torre = $_POST["Torre"];
$Apto = $_POST["Apto"];
$Vehiculo = $_POST["Vehiculo"];
$placa = $_POST["placa"];

$sql = "INSERT INTO visitantes
(nombre, documento, Torre, apto,Vehiculo, placa, hora_ingreso)
VALUES ('$nombre','$documento','$Torre','$Apto','$Vehiculo','$placa', NOW())";

$conn->query($sql);

header("Location: dashboard.php");
?>