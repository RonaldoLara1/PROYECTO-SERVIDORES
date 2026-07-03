<?php

$host = "localhost";
$usuario = "root";
$password = "";
$bd = "ecommerce";
$puerto = 3306; // o 3307 si cambiaste el puerto

$conn = new mysqli($host, $usuario, $password, $bd, $puerto);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "Conexión exitosa";
?>