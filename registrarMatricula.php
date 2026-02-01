<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // CAPTURA LOS DATOS DEL FORM
    $nombre_apoderado   = trim($_POST['nombre_apoderado']);
    $dni_apoderado      = trim($_POST['dni_apoderado']);
    $telefono_apoderado = trim($_POST['telefono_apoderado']);
    $correo_apoderado   = trim($_POST['correo_apoderado']);

    $nombre_alumno      = trim($_POST['nombre_alumno']);
    $dni_alumno         = trim($_POST['dni_alumno']);
    $nivel              = trim($_POST['nivel']);
    $grado              = trim($_POST['grado']);

    // VERIFICA SI EL DNI APODERADO YA EXISTE
    $sql = "SELECT idApoderado FROM apoderado WHERE dni = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $dni_apoderado);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // SI EXISTE, OBTIENE SU ID
        $fila = $resultado->fetch_assoc();
        $idApoderado = $fila['idApoderado'];
    } else {
        // SI NO EXISTE, VERIFICA QUE EL CORREO NO ESTÉ EN USO
        $sql = "SELECT idApoderado FROM apoderado WHERE email = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $correo_apoderado);
        $stmt->execute();
        $resultado_email = $stmt->get_result();

        if ($resultado_email->num_rows > 0) {
            echo "<script>
                    alert('El correo ya está registrado con otro apoderado.');
                    window.history.back();
                  </script>";
            exit;
        }

        // CREA EL NUEVO APODERADO
        $sql = "INSERT INTO apoderado (nombre, email, dni, telefono)
                VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $nombre_apoderado, $correo_apoderado, $dni_apoderado, $telefono_apoderado);
        $stmt->execute();
        $idApoderado = $stmt->insert_id;

        //SI EL USUARIO NO EXISTE, LO CREA
        $sql = "SELECT idUsuario FROM usuario WHERE apoderadoId = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $idApoderado);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 0) {

        //EL DNI ES USUARIO Y CONTRASEÑA
        $password = $dni_apoderado;
        $rol = 'apoderado';

        $sql = "INSERT INTO usuario (apoderadoId, usuario, contraseña, rol)
                VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("isss", $idApoderado, $dni_apoderado, $password, $rol);
        $stmt->execute();

        echo "<script>
                alert('Cuenta creada. Puede iniciar sesión con el DNI del apoderado como usuario y contraseña.');
                </script>";
        }
    }

    // GENERA UN CÓDIGO DE ALUMNO
    $codigoAlumno = "ALU" . str_pad(rand(1, 999), 3, "0", STR_PAD_LEFT);

    // INSERTA EN LA TABLA ALUMNO
    $sql = "INSERT INTO alumno (apoderadoId, codigoAlumno, nombre, nivel, grado)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("issss", $idApoderado, $codigoAlumno, $nombre_alumno, $nivel, $grado);
    $stmt->execute();
    $idAlumno = $stmt->insert_id;

    // REGISTRA MATRÍCULA
    $monto_matricula = 400;
    $estado = "Pendiente";

    $sql = "INSERT INTO matricula (alumnoId, fecha, monto, estado)
        VALUES (?, NOW(), ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ids", $idAlumno, $monto_matricula, $estado);
    $stmt->execute(); 
    $idMatricula = $stmt->insert_id;

    // CREA LAS 10 PENSIONES AUTOMÁTICAMENTE
    $meses = ["Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Diciembre"];
    $monto_pension = 235;
    $estado_pension = "Pendiente";

    $sql = "INSERT INTO pension (matriculaId, mes, monto, estado)
            VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    foreach ($meses as $mes) {
        $stmt->bind_param("isds", $idMatricula, $mes, $monto_pension, $estado_pension);
        $stmt->execute();
    }

    echo "<script>
            alert('¡Matrícula registrada correctamente.!');
            window.location = 'index.php';
          </script>";

} else {
    echo "<script>
            alert('Acceso no permitido.');
            window.location = 'index.php';
          </script>";
}
?>