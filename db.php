<?php
$conn = new mysqli("localhost", "root", "", "conjunto");

// $conn = new mysqli(
//   "sql203.infinityfree.com",
//   "if0_40824560",
//   "hThUsjaLMI",
//   "if0_40824560_democonjunto"
// );

if ($conn->connect_error) {
  die("Error de conexión");
}
?>