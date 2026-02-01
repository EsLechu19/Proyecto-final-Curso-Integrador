<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED);

session_start();
include(__DIR__ . "/../conexion.php");
require_once(__DIR__ . '/../fpdf/fpdf.php');

// Verificar sesión: permitir tanto usuarios (padres) como admins
// validarAdmin.php setea `$_SESSION['admin']` y `$_SESSION['admin_id']`
if (!(isset($_SESSION['user_id']) || (isset($_SESSION['admin']) && $_SESSION['admin'] === true) || isset($_SESSION['admin_id']))) {
    header("Location: ../login.php");
    exit();
}

// Obtener filtros desde GET (mismos que paneles/pagos.php)
$apellido = trim($_GET['apellido'] ?? '');
$grado    = trim($_GET['grado'] ?? '');
$anio     = trim($_GET['anio'] ?? '');
$estado   = trim($_GET['estado'] ?? '');

// Construir consulta (mismo cálculo de deuda_total que en paneles/pagos.php)
$sql = "SELECT 
            ap.nombre AS apoderado,
            al.nombre AS alumno,
            al.nivel,
            al.grado,
            YEAR(m.fecha) AS anio,
            SUM(
                (CASE WHEN m.estado = 'Pendiente' THEN IFNULL(m.monto,0) ELSE 0 END) +
                (CASE WHEN p.estado = 'Pendiente' THEN IFNULL(p.monto,0) ELSE 0 END)
            ) AS deuda_total
        FROM apoderado ap
        INNER JOIN alumno al       ON ap.idApoderado = al.apoderadoId
        LEFT JOIN matricula m      ON m.alumnoId     = al.idAlumno
        LEFT JOIN pension p        ON p.matriculaId  = m.idMatricula
        ";

$conds = [];
if ($apellido !== '') {
    $apellidoEsc = $conexion->real_escape_string($apellido);
    $conds[] = "ap.nombre LIKE '%{$apellidoEsc}%'";
}
if ($grado !== '') {
    $gradoEsc = $conexion->real_escape_string($grado);
    $conds[] = "al.grado = '{$gradoEsc}'";
}
if ($anio !== '') {
    $anioInt = intval($anio);
    $conds[] = "YEAR(m.fecha) = {$anioInt}";
}


if (!empty($conds)) {
    $sql .= " WHERE " . implode(" AND ", $conds);
}

$sql .= " GROUP BY ap.nombre, al.nombre, al.nivel, al.grado, YEAR(m.fecha)";

if ($estado !== '') {
    if ($estado === 'deuda') {
        $sql .= " HAVING deuda_total > 0";
    } elseif ($estado === 'completado') {
        $sql .= " HAVING deuda_total = 0";
    }
}

$sql .= " ORDER BY ap.nombre, al.nombre";

$result = $conexion->query($sql);

class PDF extends FPDF {
    function Header() {
        // Logo (ajusta la ruta si hace falta)
        $logo = __DIR__ . '/../imagenes/School/logo_M.jpg';
        if (file_exists($logo)) {
            $this->Image($logo, 10, 6, 20);
        }
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'REPORTE DE PAGOS',0,1,'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,6,'Listado generado',0,1,'C');
        $this->Ln(4);
    }
}

$pdf = new PDF('L','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

// Mostrar filtros usados
$pdf->SetFont('Arial','B',10);
$filtros = [];
if ($apellido!=='') $filtros[] = "Apellido: $apellido";
if ($grado!=='') $filtros[] = "Grado: $grado";
if ($anio!=='') $filtros[] = "Año: $anio";
if (!empty($filtros)) {
    $pdf->Cell(0,6,'Filtros: '.implode(' | ', $filtros),0,1,'L');
    $pdf->Ln(2);
}

// Cabecera de la tabla
$pdf->SetFillColor(220,220,220);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(60,8,'Apoderado',1,0,'C',true);
$pdf->Cell(60,8,'Alumno',1,0,'C',true);
$pdf->Cell(30,8,'Nivel',1,0,'C',true);
$pdf->Cell(20,8,'Grado',1,0,'C',true);
$pdf->Cell(20,8,'Fecha',1,0,'C',true);
$pdf->Cell(25,8,'Estado',1,0,'C',true);
$pdf->Cell(30,8,'Deuda (S/)',1,1,'C',true);

$pdf->SetFont('Arial','',10);
$totalGeneral = 0.0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $deuda = floatval($row['deuda_total']);
        $estado = $deuda > 0 ? 'En Deuda' : 'Completado';

        $pdf->Cell(60,7,utf8_decode($row['apoderado']),1,0,'L');
        $pdf->Cell(60,7,utf8_decode($row['alumno']),1,0,'L');
        $pdf->Cell(30,7,utf8_decode($row['nivel']),1,0,'C');
        $pdf->Cell(20,7,utf8_decode($row['grado']),1,0,'C');
        $pdf->Cell(20,7,utf8_decode($row['anio'] ?? '-'),1,0,'C');
        // Estado con color
        if ($deuda > 0) $pdf->SetTextColor(200,0,0); else $pdf->SetTextColor(0,120,0);
        $pdf->Cell(25,7,utf8_decode($estado),1,0,'C');
        $pdf->SetTextColor(0,0,0);
        $pdf->Cell(30,7,number_format($deuda,2),1,1,'R');

        $totalGeneral += $deuda;
    }
} else {
    $pdf->Cell(0,8,'No se encontraron registros con esos filtros.',1,1,'C');
}

$pdf->Ln(4);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'TOTAL DEUDA (S/): '.number_format($totalGeneral,2),0,1,'R');

$pdf->SetFont('Arial','',9);
$pdf->Cell(0,6,'Comprobante generado | Fecha: '.date('d/m/Y H:i'),0,1,'C');

$pdf->Output('I','reporte_pagos_admin.pdf');

ob_end_flush();
$conexion->close();

?>
