<?php 

include("conexion.php");

if (isset($_POST['send'])) {
    if (
        strlen($_POST['name']) >= 1 &&
        strlen($_POST['phone']) >= 1 &&
        strlen($_POST['email']) >= 1 &&
        strlen($_POST['message']) >= 1
    ) {
        $fullname = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $message = trim($_POST['message']);
        $consult = "INSERT INTO data (fullnameAgent, phoneAgent, emailAgent, messageAgent) VALUES ('$fullname','$phone','$email','$message')";

        if ($conex->query($consult) === TRUE) {
            
        } else {
            echo "Error al insertar el registro: " . $conex->error;
        }
    }
}
 ?>
