<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_pagos_colegio";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $pass = trim($_POST['password']);

    $sql = "SELECT * FROM usuario WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuarioData = $result->fetch_assoc();

        if ($pass === $usuarioData['contraseña']) {
            $_SESSION['user_id'] = $usuarioData['idUsuario'];
            $_SESSION['rol'] = $usuarioData['rol'];
            $_SESSION['dni'] = $usuarioData['usuario'];
            header("Location: sistemaPagos.php");
            exit();
        } else {
            echo "<script>alert('❌ Contraseña incorrecta'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Usuario no encontrado'); window.location='login.php';</script>";
    }
}

$conn->close();
?>
