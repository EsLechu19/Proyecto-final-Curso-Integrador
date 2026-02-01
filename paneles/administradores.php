<?php
include("../conexion.php");

if (!$conexion) {
    die("<p style='color:red;'>❌ Error: no se pudo conectar a la base de datos.</p>");
}

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $res = mysqli_query($conexion, "DELETE FROM admin WHERE idAdmin = $id");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => (bool)$res,
        'affected' => mysqli_affected_rows($conexion)
    ]);
    exit;
}

$query = "SELECT idAdmin, nombre, email, usuario, password FROM admin ORDER BY idAdmin ASC";
$resultado = mysqli_query($conexion, $query);
?>

<h2>Gestión de Administradores</h2>

<div id="tabla-admins" style="margin-top: 20px;">
  <table class="tabla-estilo">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Usuario</th>
        <th>Contraseña</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($resultado) > 0): ?>
        <?php while ($f = mysqli_fetch_assoc($resultado)): ?>
          <tr>
            <td><?= htmlspecialchars($f['idAdmin']) ?></td>
            <td><?= htmlspecialchars($f['nombre']) ?></td>
            <td><?= htmlspecialchars($f['email']) ?></td>
            <td><?= htmlspecialchars($f['usuario']) ?></td>
            <td><?= htmlspecialchars($f['password']) ?></td>
            <td>
              <button class="del" onclick="eliminarAdmin(<?= $f['idAdmin'] ?>)">Eliminar</button>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" style="text-align:center;">No hay administradores registrados.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script>
function eliminarAdmin(id) {
  if (confirm("¿Seguro que deseas eliminar este administrador?")) {
    fetch(`paneles/administradores.php?eliminar=${id}`)
      .then(() => loadPanel('administradores'));
  }
}
</script>
