<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
@session_start();

$logfile = '/tmp/crear_admin_debug.log';
@file_put_contents($logfile, "=== REQUEST " . date('c') . " ===\n", FILE_APPEND);
@file_put_contents($logfile, "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? '') . "\n", FILE_APPEND);
@file_put_contents($logfile, "REQUEST_METHOD: " . ($_SERVER['REQUEST_METHOD'] ?? '') . "\n", FILE_APPEND);
@file_put_contents($logfile, "COOKIES: " . print_r($_COOKIE, true) . "\n", FILE_APPEND);

include_once(__DIR__ . "/../conexion.php");
@file_put_contents($logfile, "conexion var set: " . (isset($conexion) ? 'yes' : 'no') . "\n", FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    @file_put_contents($logfile, "POST: " . print_r($_POST, true) . "\n", FILE_APPEND);

    header('Content-Type: application/json; charset=utf-8');

    $nombre  = trim($_POST['nombre'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($nombre === '' || $email === '' || $usuario === '' || $password === '') {
        $err = ["status" => "error", "msg" => "Faltan campos requeridos"];
        echo json_encode($err);
        @file_put_contents($logfile, "ERROR: faltan campos\n", FILE_APPEND);
        exit;
    }

    if (!isset($conexion) || !($conexion instanceof mysqli)) {
        $err = ["status" => "error", "msg" => "Error de conexión (variable \$conexion no inicializada)"];
        echo json_encode($err);
        @file_put_contents($logfile, "ERROR: conexion no existe\n", FILE_APPEND);
        exit;
    }

    try {
        $stmt = $conexion->prepare("SELECT COUNT(*) FROM admin WHERE usuario = ? OR email = ?");
        if (!$stmt) throw new Exception("Prepare failed: " . $conexion->error);
        $stmt->bind_param("ss", $usuario, $email);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count > 0) {
            $err = ["status" => "error", "msg" => "Usuario o email ya existe"];
            echo json_encode($err);
            @file_put_contents($logfile, "ERROR: usuario/email repetido\n", FILE_APPEND);
            exit;
        }

        $plain = $password;
        $stmt = $conexion->prepare("INSERT INTO admin (nombre, email, usuario, password) VALUES (?, ?, ?, ?)");
        if (!$stmt) throw new Exception("Prepare failed (insert): " . $conexion->error);
        $stmt->bind_param("ssss", $nombre, $email, $usuario, $plain);

        if ($stmt->execute()) {
            $out = ["status" => "ok", "msg" => "✅ Administrador creado"];
            echo json_encode($out);
            @file_put_contents($logfile, "OK: admin creado id=" . $stmt->insert_id . "\n", FILE_APPEND);
        } else {
            $err = ["status" => "error", "msg" => $stmt->error];
            echo json_encode($err);
            @file_put_contents($logfile, "ERROR execute: " . $stmt->error . "\n", FILE_APPEND);
        }
        $stmt->close();
        exit;
    } catch (Exception $ex) {
        @file_put_contents($logfile, "EXCEPTION: " . $ex->getMessage() . "\n", FILE_APPEND);
        echo json_encode(["status" => "error", "msg" => "Excepción: " . $ex->getMessage()]);
        exit;
    }
}

$action = htmlspecialchars($_SERVER['SCRIPT_NAME']);
?>
<div class="edit-form-container">
  <h2>Crear Nuevo Administrador</h2>
  <form class="edit-form" id="form-crear-admin" action="<?php echo $action; ?>" method="post">
    <div class="form-group">
      <label for="nombre">Nombre completo</label>
      <input type="text" id="nombre" name="nombre" required>
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
      <label for="usuario">Usuario</label>
      <input type="text" id="usuario" name="usuario" required>
    </div>

    <div class="form-group">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" minlength="6" required>
    </div>

    <div class="form-buttons">
      <button type="submit" class="btn-guardar">Guardar</button>
      <button type="button" class="btn-cancelar" onclick="loadPanelUrl('paneles/administradores.php')">Cancelar</button>
    </div>
  </form>
</div>

<script>
document.getElementById('form-crear-admin').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;
  const formData = new FormData(form);
  try {
    console.info('Enviar a:', form.action);
    const res = await fetch(form.action, {
      method: 'POST',
      body: formData,
      credentials: 'same-origin',
      cache: 'no-store'
    });

    console.info('Fetch result:', res.status, res.ok, res.headers.get('content-type'));

    const text = await res.text();
    console.info('Respuesta texto (recortada):', text.slice(0, 2000));
    if (!res.ok) {
      alert('Error HTTP ' + res.status + '. Mira la consola Network/Console.');
      return;
    }

    let data;
    try { data = JSON.parse(text); }
    catch (err) {
      console.error('No JSON:', text);
      alert('Respuesta inesperada (no JSON). Revisa la consola Network/Response.');
      return;
    }

    console.log('data:', data);
    if (data.status === 'ok') {
      alert(data.msg);
      form.reset();
      if (typeof loadPanelUrl === 'function') loadPanelUrl('paneles/administradores.php');
    } else {
      alert('Error: ' + (data.msg || 'Error desconocido'));
    }
  } catch (err) {
    console.error('Fetch error:', err);
    alert('Error en la petición. Revisa la consola y Network.');
  }
});
</script>