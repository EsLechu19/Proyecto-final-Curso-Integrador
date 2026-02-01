<?php
$host = "localhost";
$user = "root";
$pass = "";
$data = "sistema_pagos_colegio";

$conex = mysqli_connect($host, $user, $pass, $data);

if (!$conex) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}
?>
