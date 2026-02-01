<?php
include("conexion.php");
session_start();

if (!isset($_SESSION['seleccionados']) || !isset($_SESSION['total'])) {
    echo "<h3>⚠️ Sesión expirada o datos no válidos.</h3>";
    echo "<a href='sistemaPagos.php' class='btn'>Volver</a>";
    exit;
}

$metodo = $_POST['metodo'] ?? '';
$total = $_SESSION['total'] ?? 0;
$seleccionados = $_SESSION['seleccionados'];
$matriculas = $seleccionados['matriculas'] ?? [];
$pensiones = $seleccionados['pensiones'] ?? [];

$metodoOriginal = $metodo;

// Datos específicos de Yape (si el método es Yape)
$numYape = $_POST['num_yape'] ?? null;
$codigoYape = $_POST['codigo_yape'] ?? null;

$tipoTarjeta = $_POST['tipo_tarjeta'] ?? '';

if ($metodoOriginal === 'tarjeta' && $tipoTarjeta) {
    // Guardamos en BD el tipo de tarjeta como "Credito" o "Debito"
    $metodo = ucfirst(strtolower($tipoTarjeta));
} elseif ($metodoOriginal === 'yape') {
    $metodo = "Yape";
} elseif ($metodoOriginal === 'plin') {
    $metodo = "Plin";
} elseif ($metodoOriginal === 'efectivo') {
    $metodo = "Efectivo";
}

// Validación específica cuando el método es Yape
if ($metodo === 'Yape') {
    if (empty($numYape) || empty($codigoYape)) {
        echo "<h3>❌ Faltan datos de Yape.</h3>";
        echo "<a href='sistemaPagos.php' class='btn'>Volver</a>";
        exit;
    }
}


if (!$metodo || $total <= 0) {
    echo "<h3>❌ Faltan datos del formulario.</h3>";
    echo "<a href='sistemaPagos.php' class='btn'>Volver</a>";
    exit;
}

if (empty($matriculas) && empty($pensiones)) {
    echo "<h3>⚠️ No hay elementos seleccionados para pagar.</h3>";
    echo "<a href='sistemaPagos.php' class='btn'>Volver</a>";
    exit;
}

$conexion->begin_transaction();

try {
    if (!empty($matriculas)) {
        $sql = "INSERT INTO pago (pensionId, fechaPago, monto, metodo, estado)
                VALUES (NULL, NOW(), ?, ?, 'Pagado')";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error al preparar la consulta de PAGO de Matrícula: " . $conexion->error);
        }

        $stmt->bind_param("ds", $total, $metodo);
        $stmt->execute();

        // ID del pago recién generado
        $idPagoGenerado = $conexion->insert_id;

        $stmt->close();

        // Si el método fue Yape, registramos el detalle en pago_yape
        if ($metodo === 'Yape') {
            $sqlYape = "INSERT INTO pago_yape (idPago, celular, codigo) VALUES (?, ?, ?)";
            $stmtYape = $conexion->prepare($sqlYape);
            if (!$stmtYape) {
                throw new Exception("Error al preparar la consulta de PAGO_YAPE (Matrícula): " . $conexion->error);
            }
            $stmtYape->bind_param("iss", $idPagoGenerado, $numYape, $codigoYape);
            $stmtYape->execute();
            $stmtYape->close();
        }

        foreach ($matriculas as $pago_id) {
            $idMatricula = (int) explode('-', $pago_id)[1];
            $conexion->query("UPDATE matricula SET estado='Pagado' WHERE idMatricula=$idMatricula");
        }
    }

    if (!empty($pensiones)) {
        $sql = "INSERT INTO pago (pensionId, fechaPago, monto, metodo, estado)
                VALUES (?, NOW(), ?, ?, 'Pagado')";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error al preparar la consulta de PAGO de Pensión: " . $conexion->error);
        }

        foreach ($pensiones as $pago_id) {
            $idPension = (int) explode('-', $pago_id)[1];

            $sqlMonto = "SELECT monto FROM PENSION WHERE idPension = ?";
            $stmtMonto = $conexion->prepare($sqlMonto);
            $stmtMonto->bind_param("i", $idPension);
            $stmtMonto->execute();
            $resultMonto = $stmtMonto->get_result();
            $rowMonto = $resultMonto->fetch_assoc();
            $montoPension = $rowMonto ? floatval($rowMonto['monto']) : 0.00;
            $stmtMonto->close();

            if ($montoPension > 0) {
                $stmt->bind_param("ids", $idPension, $montoPension, $metodo);
                $stmt->execute();

                // ID del pago recién generado
                $idPagoGenerado = $conexion->insert_id;

                // Si el método fue Yape, registramos el detalle en pago_yape
                if ($metodo === 'Yape') {
                    $sqlYape = "INSERT INTO pago_yape (idPago, celular, codigo) VALUES (?, ?, ?)";
                    $stmtYape = $conexion->prepare($sqlYape);
                    if (!$stmtYape) {
                        throw new Exception("Error al preparar la consulta de PAGO_YAPE (Pensión): " . $conexion->error);
                    }
                    $stmtYape->bind_param("iss", $idPagoGenerado, $numYape, $codigoYape);
                    $stmtYape->execute();
                    $stmtYape->close();
                }

                $conexion->query("UPDATE pension SET estado='Pagado' WHERE idPension=$idPension");
            }
        }

        $stmt->close();
    }

    $conexion->commit();

    unset($_SESSION['seleccionados'], $_SESSION['total'], $_SESSION['tipo']);

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title>Pago Confirmado</title>
        <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --bg: #F0EEEE;
            --card-bg: #ffffff;
            --accent-green: #28a745;
            --accent-blue: #0895D4;
            --text-secondary: #485663;
        }

        html,body { height:100%; margin:0; font-family: 'Poppins', sans-serif; background: var(--bg); }
        .wrap {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
        }
        .plin-card {
            width:100%;
            max-width:520px;
            background: var(--card-bg);
            border-radius:16px;
            padding:28px 36px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            text-align:center;
            animation: plinAppear .36s ease-out;
        }
        @keyframes plinAppear {
            from { transform: translateY(18px); opacity:0 }
            to { transform: translateY(0); opacity:1 }
        }
        .plin-icon {
            font-size:64px;
            color: var(--accent-green);
            margin-bottom:12px;
            transform: scale(.6);
            opacity:0;
            animation: pop .36s ease forwards;
        }
        @keyframes pop { to { transform: scale(1); opacity:1 } }

        .plin-title { color: var(--accent-green); font-size:20px; margin:6px 0 12px; font-weight:600; }
        .plin-text { color: var(--text-secondary); font-size:15px; margin:6px 0; }
        .plin-hr { height:1px; background:#eee; border:none; margin:18px 0; }

        .plin-actions { display:flex; gap:12px; justify-content:center; margin-top:12px; flex-wrap:wrap; }

        .plin-btn {
            display:inline-block;
            padding:10px 20px;
            border-radius:10px;
            text-decoration:none;
            font-weight:600;
            transition:all .16s ease;
        }

        .plin-btn-download {
            background:#fff;
            border:1px solid #ddd;
            color:#333;
            box-shadow:0 6px 18px rgba(0,0,0,0.05);
        }
        .plin-btn-download:hover {
            transform: translateY(-3px);
            box-shadow:0 10px 22px rgba(0,0,0,0.1);
        }

        .plin-btn-primary {
            background: var(--accent-blue);
            color: #fff;
            box-shadow:0 6px 18px rgba(8,149,212,0.14);
        }
        .plin-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(8,149,212,0.18);
        }

        .meta { font-size:14px; color:var(--text-secondary); margin-top:8px; }
        </style>
    </head>
    <body>
        <div class="wrap">
            <div class="plin-card" role="region" aria-labelledby="plin-title">
                <div class="plin-icon" aria-hidden="true">✅</div>
                <div id="plin-title" class="plin-title">Pago realizado con éxito</div>

                <div class="plin-text"><strong>Método de pago:</strong> <?= htmlspecialchars($metodo) ?></div>
                <div class="plin-text"><strong>Total pagado:</strong> S/ <?= number_format($total, 2) ?></div>

                <div class="plin-hr" role="separator" aria-hidden="true"></div>
                <div class="plin-text meta">Gracias por tu pago. Puedes volver al sistema para ver tus pagos actualizados.</div>

                <div class="plin-actions">
                <?php
                //OBTIEE ID DEL ALUMNO
                $idAlumnoPagado = $seleccionados['idAlumno'] ?? 0;
                ?>
                <!--
                <a href="reporte_pagos.php?idAlumno=<?= $idAlumnoPagado ?>" class="plin-btn plin-btn-download" target="_blank">📄 Descargar Comprobante</a>
                -->
                <a href="sistemaPagos.php" class="plin-btn plin-btn-primary">⬅️ Volver al Sistema de Pagos</a>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php

} catch (Exception $e) {
    $conexion->rollback();
    echo "
    <div class='container resumen'>
        <h3>❌ Error al registrar el pago:</h3>
        <p>" . htmlspecialchars($e->getMessage()) . "</p>
        <div class='botones'>
            <a href='sistemaPagos.php' class='btn'>Volver</a>
        </div>
    </div>";
}

$conexion->close();
?>
