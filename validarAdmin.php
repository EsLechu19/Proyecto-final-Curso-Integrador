<?php
session_start();
include(__DIR__ . "/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) {
        echo "<script>alert('⚠️ Complete todos los campos'); window.location='admin_login.php';</script>";
        exit();
    }

    $stmt = $conexion->prepare("SELECT * FROM admin WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();   
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['idAdmin'];
            $_SESSION['usuario'] = $admin['usuario'];
            $_SESSION['nombre'] = $admin['nombre'];
            $_SESSION['admin'] = true;

            header("Location: admin_panel.php");
            exit();
        } else {
            echo "<script>alert('❌ Contraseña incorrecta'); window.location='admin_login.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Usuario no encontrado'); window.location='admin_login.php';</script>";
    }

    $stmt->close();
}
$conexion->close();
?>
