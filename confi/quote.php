<?php
include("conexion.php");

if (isset($_POST['send'])) {
    if (
        strlen($_POST['name']) >= 1 &&
        strlen($_POST['dni']) >= 1 &&
        strlen($_POST['phone']) >= 1 &&
        strlen($_POST['email']) >= 1 &&
        isset($_POST['grade']) && strlen($_POST['grade']) >= 1 &&
        strlen($_POST['childname']) >= 1 &&
        strlen($_POST['childdni']) >= 1 &&
        strlen($_POST['childdate']) >= 1 
    ) {
        $pafullname = trim($_POST['name']);
        $padni = trim($_POST['dni']);
        $paphone = trim($_POST['phone']);
        $paemail = trim($_POST['email']);
        $selectedOption = $_POST['grade'];
        $childfullname = trim($_POST['childname']);
        $childdni = trim($_POST['childdni']);
        $childdate = trim($_POST['childdate']);
   
       
        $insertquote = "INSERT INTO quote (paname, padni, paphone, paemail, childgrade,childname, childdni, childbirthday) VALUES ('$pafullname','$padni','$paphone','$paemail','$selectedOption', '$childfullname','$childdni','$childdate')";

        if ($conex->query($insertquote) === TRUE) {
            
        } else {
            echo "Error al insertar el registro: " . $conex->error;
        }
    }
}
?>


	