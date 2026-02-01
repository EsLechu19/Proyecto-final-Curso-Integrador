<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "sistema_pagos_colegio";

$conexion = new mysqli($servername, $username, $password, $database);

if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}
?>
