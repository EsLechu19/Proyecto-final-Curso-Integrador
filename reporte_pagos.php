<?php
ob_start();
error_reporting(E_ALL & ~E_DEPRECATED);

require_once(__DIR__ . '/fpdf/fpdf.php');
include("conexion.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$idUsuario = intval($_SESSION['user_id']);
$idAlumno = intval($_GET['idAlumno'] ?? 0);
if ($idAlumno <= 0) {
    ob_end_clean();
    die("Parámetro idAlumno inválido.");
}

// CONSULTA ALUMNO
$sqlAlumno = "SELECT al.idAlumno, al.nombre, al.nivel, al.grado 
              FROM ALUMNO al
              INNER JOIN APODERADO ap ON al.apoderadoId = ap.idApoderado
              INNER JOIN USUARIO u ON u.apoderadoId = ap.idApoderado
              WHERE al.idAlumno = ? AND u.idUsuario = ?";
$stmt = $conexion->prepare($sqlAlumno);
$stmt->bind_param("ii", $idAlumno, $idUsuario);
$stmt->execute();
$resultAlumno = $stmt->get_result();

if ($resultAlumno->num_rows === 0) {
    ob_end_clean();
    die("No se encontró un alumno asociado a este padre.");
}

$alumno = $resultAlumno->fetch_assoc();
$stmt->close();

// ======== CONFIGURAR PDF ========

class PDF extends FPDF
{

    function Header()
    {

        // Fondo gris suave
        $this->SetFillColor(255, 255, 255);
        $this->Rect(0, 0, 210, 30, 'F');

        // Logo
        $logo = __DIR__ . '/imagenes/School/logo_M.jpg';
        if (file_exists($logo)) {
            $this->Image($logo, 10, 5, 25);
        }

        // Título
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(40, 40, 40);
        $this->Cell(0, 10, 'REPORTE DE PAGOS', 0, 1, 'C');

        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 5, 'Sistema de Reporte Escolar', 0, 1, 'C');
        $this->Ln(8);
    }

    // Línea separadora elegante
    function Linea()
    {
        $this->SetDrawColor(180, 180, 180);
        $this->SetLineWidth(0.4);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(3);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// ======== DATOS DEL ALUMNO (CAJA) ========

$pdf->SetFillColor(245, 245, 245);
$pdf->SetDrawColor(180, 180, 180);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Datos del Alumno', 0, 1, 'L');

$pdf->SetFont('Arial', '', 11);

// --- Contenedor gris ---
$pdf->SetFillColor(230, 230, 230); 
$pdf->Rect(10, 45, 190, 30, 'F'); // x=10, y=45, ancho=190, alto=30

// --- Posición inicial centrada verticalmente dentro del cuadro ---
$startY = 45 + 5; // margen superior dentro del cuadro

// Etiqueta + valor alineados
$pdf->SetXY(20, $startY);
$pdf->Cell(30, 7, "Nombre:", 0, 0);
$pdf->Cell(120, 7, utf8_decode($alumno['nombre']), 0, 1);

$pdf->SetXY(20, $startY + 7);
$pdf->Cell(30, 7, "Nivel:", 0, 0);
$pdf->Cell(120, 7, utf8_decode($alumno['nivel']), 0, 1);

$pdf->SetXY(20, $startY + 14);
$pdf->Cell(30, 7, "Grado:", 0, 0);
$pdf->Cell(120, 7, utf8_decode($alumno['grado']), 0, 1);

$pdf->Ln(10);
$pdf->Linea();


// ======== CONSULTA PAGOS ========

$total = 0;

// Matrícula
$sqlMatricula = "SELECT 'Matrícula' AS concepto, '*' AS mes, monto, estado 
                 FROM MATRICULA 
                 WHERE alumnoId = ? AND estado = 'Pagado'";
$m1 = $conexion->prepare($sqlMatricula);
$m1->bind_param("i", $idAlumno);
$m1->execute();
$rMat = $m1->get_result();

// Pensiones
$sqlPensiones = "SELECT 'Pensión' AS concepto, mes, monto, estado 
                 FROM PENSION 
                 WHERE matriculaId IN (SELECT idMatricula FROM MATRICULA WHERE alumnoId = ?)
                 AND estado = 'Pagado'";
$p1 = $conexion->prepare($sqlPensiones);
$p1->bind_param("i", $idAlumno);
$p1->execute();
$rPen = $p1->get_result();

// ======== TABLA ========

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(220, 220, 220);
$pdf->Cell(50, 10, 'Concepto', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Mes', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Monto (S/)', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Estado', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 11);

// Matrícula
while ($row = $rMat->fetch_assoc()) {
    $pdf->Cell(50, 10, utf8_decode($row['concepto']), 1, 0, 'C');
    
    // Para matrícula, mostrar "Anual" en lugar de "*"
    if ($row['concepto'] == 'Matrícula') {
        $pdf->Cell(40, 10, 'ANUAL', 1, 0, 'C');
    } else {
        $pdf->Cell(40, 10, $row['mes'], 1, 0, 'C');
    }
    
    $pdf->Cell(50, 10, number_format($row['monto'], 2), 1, 0, 'C');
    $pdf->Cell(50, 10, utf8_decode($row['estado']), 1, 1, 'C');
    $total += $row['monto'];
}

// Pensiones
while ($row = $rPen->fetch_assoc()) {
    $pdf->Cell(50, 10, utf8_decode($row['concepto']), 1, 0, 'C');
    $pdf->Cell(40, 10, utf8_decode($row['mes']), 1, 0, 'C');
    $pdf->Cell(50, 10, number_format($row['monto'], 2), 1, 0, 'C');
    $pdf->Cell(50, 10, utf8_decode($row['estado']), 1, 1, 'C');
    $total += $row['monto'];
}

// TOTAL
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(90, 10, 'TOTAL PAGADO', 1, 0, 'C');
$pdf->Cell(50, 10, number_format($total, 2), 1, 0, 'C');
$pdf->Cell(50, 10, '', 1, 1, 'C');

$pdf->Ln(5);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 10, utf8_decode("Comprobante generado automáticamente | Fecha: " . date("d/m/Y H:i")), 0, 1, 'C');

// DESCARGAR PDF
$pdf->Output('I', 'reporte_pagos.pdf');

ob_end_flush();
$conexion->close();
?>