<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_pagos_colegio";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$userId = $_SESSION['user_id'];

$sql = "SELECT al.idAlumno, al.nombre AS alumno_nombre, al.nivel, al.grado, ap.nombre AS apoderado_nombre
        FROM USUARIO u
        INNER JOIN APODERADO ap ON u.apoderadoId = ap.idApoderado
        INNER JOIN ALUMNO al ON ap.idApoderado = al.apoderadoId
        WHERE u.idUsuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$alumnos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Función para determinar si una pensión está en deuda o pendiente
function obtenerEstadoDeuda($mes, $año, $estadoPago) {
    // Si ya está pagado, no hay deuda
    if ($estadoPago == "Pagado") {
        return "<span style='color:green'>Sin deuda</span>";
    }
    
    // Mapear nombres de meses a números
    $meses = [
        'Enero' => 1, 'Febrero' => 2, 'Marzo' => 3, 'Abril' => 4,
        'Mayo' => 5, 'Junio' => 6, 'Julio' => 7, 'Agosto' => 8,
        'Septiembre' => 9, 'Octubre' => 10, 'Noviembre' => 11, 'Diciembre' => 12
    ];
    
    $mesNumero = $meses[$mes] ?? 0;
    $añoActual = date('Y');
    $mesActual = date('n');
    
    // Si el año es mayor al actual, está pendiente
    if ($año > $añoActual) {
        return "<span style='color:blue'>PENDIENTE</span>";
    }
    
    // Si el año es igual al actual
    if ($año == $añoActual) {
        // Si el mes es mayor al actual, está pendiente
        if ($mesNumero > $mesActual) {
            return "<span style='color:blue'>PENDIENTE</span>";
        }
        // Si el mes es igual o menor al actual y no está pagado, está en deuda
        else {
            return "<span style='color:red'>EN DEUDA</span>";
        }
    }
    
    // Si el año es menor al actual, está en deuda
    return "<span style='color:red'>EN DEUDA</span>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Pagos</title>
    <link rel="stylesheet" href="css/pagos.css">
</head>

<body>
    <div class="container">

        <?php if (!empty($alumnos)): ?>
            <h1>Bienvenido, <?= htmlspecialchars($alumnos[0]['apoderado_nombre']); ?> 👋</h1>

            <form method="POST" action="pagar.php">
                <div class="main-layout">

                    <div class="content-left">

                        <?php foreach ($alumnos as $alumno): ?>
                        <section class="alumno-card">

                            <h2><?= htmlspecialchars($alumno['alumno_nombre']); ?></h2>
                            <p><?= htmlspecialchars($alumno['nivel']); ?> | Grado: <?= htmlspecialchars($alumno['grado']); ?></p>

                            <a href="reporte_pagos.php?idAlumno=<?= $alumno['idAlumno']; ?>" 
                               target="_blank" 
                               class="btn-comprobante">
                               📄 Ver Comprobante de Pagos
                            </a>

                            <!-- MATRÍCULA -->
                            <?php
                            $sql = "SELECT idMatricula, fecha, monto, estado, YEAR(fecha) as año 
                                    FROM MATRICULA 
                                    WHERE alumnoId = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $alumno['idAlumno']);
                            $stmt->execute();
                            $resultMatricula = $stmt->get_result();
                            $matriculaData = null;
                            if ($row = $resultMatricula->fetch_assoc()):
                                $matriculaData = $row;
                            ?>

                                <h3>Matrícula</h3>
                                <table class="tabla">
                                    <thead>
                                        <tr>
                                            <th>Sel.</th>
                                            <th>Concepto</th>
                                            <th>Monto</th>
                                            <th>Año</th>
                                            <th>Grado</th>
                                            <th>Estado</th>
                                            <th>Deuda</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td><input type="checkbox" name="pagoSeleccionado[]" value="m-<?= $row['idMatricula']; ?>" <?= $row['estado']=="Pagado" ? "disabled" : ""; ?>></td>
                                            <td>Matrícula</td>
                                            <td>S/.<?= number_format($row['monto'],2); ?></td>
                                            <td><?= htmlspecialchars($row['año']); ?></td>
                                            <td><?= htmlspecialchars($alumno['grado']); ?></td>
                                            <td><?= $row['estado']=="Pagado" ? "<span style='color:green'>✔ Pagado</span>" : $row['estado']; ?></td>
                                            <td>
                                                <?php if ($row['estado']=="Pagado"): ?>
                                                    <span style='color:green'>Sin deuda</span>
                                                <?php else: ?>
                                                    <span style='color:red'>EN DEUDA</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <!-- PENSIONES -->
                            <?php
                            if ($matriculaData):
                                $sql = "SELECT idPension, mes, monto, estado FROM PENSION WHERE matriculaId = ?";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("i", $matriculaData['idMatricula']);
                                $stmt->execute();
                                $resultPensiones = $stmt->get_result();
                            ?>

                            <h3>Pensiones</h3>
                            <table class="tabla">
                                <thead>
                                    <tr>
                                        <th>Sel.</th>
                                        <th>Mes</th>
                                        <th>Monto</th>
                                        <th>Año</th>
                                        <th>Grado</th>
                                        <th>Estado</th>
                                        <th>Deuda</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php while ($p = $resultPensiones->fetch_assoc()):
                                        $anioPension = $p['año'] ?? date('Y');
                                    ?>
                                    <tr>
                                        <td><input type="checkbox" name="pagoSeleccionado[]" value="p-<?= $p['idPension']; ?>" <?= ($p['estado']=="Pagado") ? "disabled" : ""; ?>></td>
                                        <td><?= htmlspecialchars($p['mes']); ?></td>
                                        <td>S/.<?= number_format($p['monto'],2); ?></td>
                                        <td><?= htmlspecialchars($anioPension); ?></td>
                                        <td><?= htmlspecialchars($alumno['grado']); ?></td>
                                        <td><?= ($p['estado']=="Pagado") ? "<span style='color:green'>✔ Pagado</span>" : htmlspecialchars($p['estado']); ?></td>
                                        <td>
                                            <?= obtenerEstadoDeuda($p['mes'], $anioPension, $p['estado']); ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>

                            </table>
                            <?php endif; ?>
                        </section>
                        <?php endforeach; ?>

                    </div>

                    <!-- LADO DERECHO -> BOTÓN DE PAGO -->
                    <div class="content-right">
                        <button type="submit" class="btn-pagar">Ir a Pagar 💳</button>
                        <a href="logout.php" class="logout-btn">Cerrar sesión</a>
                    </div>

                </div>
            </form>

        <?php else: ?>
            <h1>No se encontraron alumnos registrados.</h1>
        <?php endif; ?>

    </div>
</body>
</html>

<?php $conn->close(); ?>