<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "consultas_tienda";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error crítico de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
