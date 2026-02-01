<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validar si se seleccionó algo
if (empty($_POST['pagoSeleccionado'])) {
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Selección Requerida - Sistema de Pagos</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="css/pago_requerido.css">
    </head>
    <body>
        <div class="error-container">
            <div class="error-icon">
                <i class="bi bi-exclamation-diamond-fill"></i>
            </div>
            <h1 class="error-title">Selección Requerida</h1>
            <p class="error-message">
                Para continuar con el proceso de pago, necesitas seleccionar al menos un concepto de pago.<br>
                Por favor, regresa y elige los items que deseas pagar.
            </p>
            <a href="sistemaPagos.php" class="btn-return">
                <i class="fas fa-arrow-left"></i>
                Volver al Sistema de Pagos
            </a>
        </div>
    </body>
    </html>';
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_pagos_colegio";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$total = 0.00;
$matriculasSeleccionadas = [];
$pensionesSeleccionadas = [];

foreach ($_POST['pagoSeleccionado'] as $pago) {
    $partes = explode('-', $pago, 2);
    if (count($partes) !== 2) continue;

    $tipo = $partes[0];
    $id = intval($partes[1]);

    if ($tipo === 'm') {
        $tabla = 'MATRICULA';
        $col = 'idMatricula';
        $matriculasSeleccionadas[] = $pago;
    } elseif ($tipo === 'p') {
        $tabla = 'PENSION';
        $col = 'idPension';
        $pensionesSeleccionadas[] = $pago;
    } else continue;

    $stmt = $conn->prepare("SELECT monto FROM $tabla WHERE $col = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $total += floatval($row['monto']);
    }
    $stmt->close();
}

// Guardar en sesión
$_SESSION['seleccionados'] = [
    'matriculas' => $matriculasSeleccionadas,
    'pensiones' => $pensionesSeleccionadas
];
$_SESSION['total'] = round($total, 2);

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seleccionar Método de Pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/metodo_pago.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h4>Selecciona tu método de pago</h4>

                <form id="formPago" method="POST" action="procesarPago.php">
                    <div class="mb-3">
                        <div class="section-title">Métodos de pago disponibles</div>
                        
                        <div class="payment-option">
                            <input type="radio" name="metodo" value="tarjeta" id="tarjeta" required>
                            <span class="payment-icon">💳</span>
                            <label for="tarjeta" class="mb-0 flex-grow-1">Tarjeta de Crédito/Débito</label>
                        </div>
                        
                        <div class="payment-option">
                            <input type="radio" name="metodo" value="yape" id="yape">
                            <span class="payment-icon">📱</span>
                            <label for="yape" class="mb-0 flex-grow-1">Yape</label>
                        </div>
                        
                        <div class="payment-option">
                            <input type="radio" name="metodo" value="plin" id="plin">
                            <span class="payment-icon">📱</span>
                            <label for="plin" class="mb-0 flex-grow-1">Plin</label>
                        </div>
                    </div>

                    <div id="campos-extra" class="payment-details"></div>

                    <input type="hidden" name="total" value="<?= $total ?>">

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="sistemaPagos.php" class="back-link">
                            <i class="fas fa-arrow-left me-2"></i> Cancelar y volver
                        </a>
                        <button type="submit" name="confirmarPago" class="btn btn-success">
                            <i class="fas fa-lock me-2"></i> Confirmar Pago
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-md-5">
                <div class="resumen">
                    <h5>Resumen de pago</h5>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total a pagar:</span>
                        <span class="total-amount">S/ <?= number_format($total, 2) ?></span>
                    </div>
                    <div class="mt-3 p-3 bg-light rounded">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i> 
                            Tus datos están protegidos con encriptación de alta seguridad
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const radios = document.querySelectorAll('input[name="metodo"]');
        const camposExtra = document.getElementById('campos-extra');
        const formPago = document.getElementById('formPago');
        
        // Función para actualizar la apariencia de las opciones seleccionadas
        function updateSelectedOption() {
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            const selectedRadio = document.querySelector('input[name="metodo"]:checked');
            if (selectedRadio) {
                selectedRadio.closest('.payment-option').classList.add('selected');
            }
        }
        
        // Inicializar estado de las opciones
        updateSelectedOption();

        radios.forEach(r => {
            r.addEventListener('change', () => {
                updateSelectedOption();
                
                let metodo = r.value;
                let html = "";

                if (metodo === "tarjeta") {
                    html = `
                    <div class="card p-4">
                        <h5 class="mb-3">Datos de la Tarjeta</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de tarjeta</label>
                            <div class="d-flex">
                                <div class="card-type-option">
                                    <input type="radio" name="tipo_tarjeta" value="credito" id="credito" required>
                                    <label for="credito" class="mb-0">💰 Crédito</label>
                                </div>
                                <div class="card-type-option">
                                    <input type="radio" name="tipo_tarjeta" value="debito" id="debito" required>
                                    <label for="debito" class="mb-0">🏦 Débito</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Número de tarjeta</label>
                            <input type="text" name="num_tarjeta" class="form-control" maxlength="16" required pattern="\\d{16}" placeholder="1234 5678 9012 3456">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de expiración</label>
                                <input type="text"
                                    name="expiracion"
                                    id="expiracion"
                                    class="form-control"
                                    required
                                    minlength="7"
                                    maxlength="7"
                                    placeholder="MM/AAAA"
                                    pattern="^(0[1-9]|1[0-2])\\/\\d{4}$">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">CVV</label>
                                <input type="text" name="cvv" class="form-control" maxlength="3" required pattern="\\d{3}" placeholder="123">
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <label class="form-label">Nombre del titular</label>
                            <input type="text" name="titular" class="form-control" required placeholder="Como aparece en la tarjeta">
                        </div>
                    </div>`;

                } else if (metodo === "yape") {
                    html = `
                    <div class="card p-4">
                        <h5 class="mb-3">Pagar con Yape</h5>
                        <p class="text-muted">
                            Escanea el código con tu app Yape, realiza el pago y luego ingresa los datos de confirmación.
                        </p>
                        <div class="text-center mb-3">
                            <img src="imagenes/yape_qr.png" alt="QR Yape" style="max-width:200px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Número de celular asociado</label>
                            <input type="text" name="num_yape" class="form-control"
                                maxlength="9" required pattern="\\d{9}" placeholder="Ej: 987654321">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Código de aprobación</label>
                            <input type="text" name="codigo_yape" class="form-control"
                                maxlength="6" required pattern="\\d{6}" placeholder="6 dígitos">
                        </div>
                    </div>`;
                } else if (metodo === "plin") {
                    html = `
                    <div class="card p-4">
                        <h5 class="mb-3">Pagar con Plin</h5>
                        <p class="text-muted">
                            Escanea el código con tu app Plin, realiza el pago y luego ingresa los datos de confirmación.
                        </p>

                        <div class="text-center mb-3">
                            <img src="imagenes/yape_qr.png" alt="QR Plin" style="max-width:200px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Número de celular asociado</label>
                            <input type="text" name="num_plin" class="form-control"
                                maxlength="9" required pattern="\\d{9}" placeholder="Ej: 987654321">
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Código de aprobación</label>
                            <input type="text" name="codigo_plin" class="form-control"
                                maxlength="6" required pattern="\\d{6}" placeholder="6 dígitos">
                        </div>
                    </div>`;
                }

                camposExtra.innerHTML = html;

                // Agregar funcionalidad de formato para fecha de expiración
                let expInput = document.getElementById("expiracion");
                if (expInput) {
                    expInput.addEventListener("input", function () {
                        let valor = this.value.replace(/\D/g, "");

                        if (valor.length >= 3) {
                            this.value = valor.substring(0, 2) + "/" + valor.substring(2, 6);
                        } else {
                            this.value = valor;
                        }
                    });

                    expInput.addEventListener("blur", function () {
                        const regex = /^(0[1-9]|1[0-2])\/\d{4}$/;

                        if (!regex.test(this.value)) {
                            this.setCustomValidity("Formato inválido. Use MM/AAAA");
                        } else {
                            this.setCustomValidity("");
                        }
                    });
                }
                
                // Agregar funcionalidad para las opciones de tipo de tarjeta
                document.querySelectorAll('.card-type-option').forEach(option => {
                    option.addEventListener('click', function() {
                        document.querySelectorAll('.card-type-option').forEach(opt => {
                            opt.classList.remove('selected');
                        });
                        this.classList.add('selected');
                    });
                });
            });
        });
    </script>
</body>
</html>