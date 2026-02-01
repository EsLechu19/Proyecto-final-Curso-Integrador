<?php
include("../conexion.php");

// Eliminar
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM pension WHERE idPension=$id");
}

// Editar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_id'])) {
    $id = intval($_POST['editar_id']);
    $mes = $_POST['mes'];
    $monto = floatval($_POST['monto']);
    $estado = $_POST['estado'];
    $conexion->query("UPDATE pension SET mes='$mes', monto=$monto, estado='$estado' WHERE idPension=$id");
}

// Filtros por GET: nombre del alumno y código
$nombreAlumno = trim($_GET['nombre'] ?? '');
$codigoAlumno = trim($_GET['codigo'] ?? '');
$estado = trim($_GET['estado'] ?? '');

$sql = "SELECT p.idPension, p.matriculaId, p.mes, p.monto, p.estado, a.nombre AS alumno, a.codigoAlumno AS codigo
        FROM pension p
        LEFT JOIN matricula m ON p.matriculaId = m.idMatricula
        LEFT JOIN alumno a ON m.alumnoId = a.idAlumno";

$conds = [];
if ($nombreAlumno !== '') {
    $nEsc = $conexion->real_escape_string($nombreAlumno);
    $conds[] = "a.nombre LIKE '%{$nEsc}%'";
}
if ($codigoAlumno !== '') {
    $cEsc = $conexion->real_escape_string($codigoAlumno);
    $conds[] = "a.codigoAlumno = '{$cEsc}'";
}

if ($estado !== '') {
    $eEsc = $conexion->real_escape_string($estado);
    // Esperamos valores 'Pagado' o 'Pendiente' desde el select
    if (in_array($eEsc, ['Pagado','Pendiente'])) {
        $conds[] = "p.estado = '{$eEsc}'";
    }
}

if (!empty($conds)) {
    $sql .= ' WHERE ' . implode(' AND ', $conds);
}

$sql .= ' ORDER BY a.nombre, p.mes';

$resultado = $conexion->query($sql);
?>

<h2>Gestión de Pensiones</h2>

<form id="filtroPensiones" method="GET" action="/TPW/paneles/pensiones.php" style="margin-bottom:15px;">
    <label>Nombre del alumno:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($nombreAlumno) ?>" placeholder="Ej: Ana Torres">

    <label style="margin-left:10px;">Código:</label>
    <input type="text" name="codigo" value="<?= htmlspecialchars($codigoAlumno) ?>" placeholder="Ej: A123">

    <label style="margin-left:10px;">Estado:</label>
    <select name="estado">
        <option value="" <?= $estado === '' ? 'selected' : '' ?>>Todos</option>
        <option value="Pagado" <?= $estado === 'Pagado' ? 'selected' : '' ?>>Pagado</option>
        <option value="Pendiente" <?= $estado === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
    </select>

    <button type="submit" style="background-color:green; color:white; margin-left:8px;">Filtrar</button>
    <button type="button" id="resetPensiones" style="margin-left:8px;">Limpiar</button>
</form>

<table>
<tr>
    <th>Alumno</th>
    <th>Código</th>
    <th>Mes</th>
    <th>Monto</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($f = $resultado->fetch_assoc()): ?>
<tr>
    <td><?= $f['alumno'] ?></td>
    <td><?= htmlspecialchars($f['codigo'] ?? $f['matriculaId']) ?></td>
    <td><?= $f['mes'] ?></td>
    <td>S/ <?= number_format($f['monto'],2) ?></td>
    <td><?= $f['estado'] ?></td>
    <td>
        <button class="edit" data-tipo="pension" data-id="<?= $f['idPension'] ?>">Editar</button>
        <button class="del" data-tipo="pension" data-id="<?= $f['idPension'] ?>">Eliminar</button>
    </td>
</tr>
<?php endwhile; ?>
</table>

<div id="form-editar" style="margin-top:20px; display:none;">
    <h3>Editar Pensión</h3>
    <form method="POST">
        <input type="hidden" name="editar_id" id="editar_id">
        <label>Mes:</label><br>
        <input type="text" name="mes" id="mes"><br>
        <label>Monto:</label><br>
        <input type="number" step="0.01" name="monto" id="monto"><br>
        <label>Estado:</label><br>
        <input type="text" name="estado" id="estado"><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cancelarEdicion()">Cancelar</button>
    </form>
</div>

<script>
(function(){
    var form = document.getElementById('filtroPensiones');
    if (!form) return;

    form.addEventListener('submit', function(e){
        if (typeof insertHtml !== 'function') return;
        e.preventDefault();
        var params = new URLSearchParams(new FormData(form)).toString();
        var url = form.getAttribute('action') || window.location.pathname;
        var btn = form.querySelector('button[type=submit]');
        if (btn) { btn.disabled = true; btn.dataset.origText = btn.textContent; btn.textContent = 'Cargando...'; }

        fetch(url + (params ? ('?' + params) : ''), { credentials: 'same-origin', cache: 'no-store' })
            .then(function(resp){ if(!resp.ok) throw new Error('HTTP ' + resp.status); return resp.text(); })
            .then(function(html){ insertHtml(html); })
            .catch(function(err){ console.error('Error al filtrar pensiones:', err); })
            .finally(function(){ if (btn) { btn.disabled = false; btn.textContent = btn.dataset.origText || 'Filtrar'; } });
    });

    var resetBtn = document.getElementById('resetPensiones');
    if (resetBtn) {
        resetBtn.addEventListener('click', function(){
            Array.from(form.elements).forEach(function(el){
                if (!el.name) return;
                if (el.type === 'button' || el.type === 'submit') return;
                if (el.tagName.toLowerCase() === 'select') el.selectedIndex = 0;
                else el.value = '';
            });
            var baseUrl = (form.getAttribute('action') || window.location.pathname).split('?')[0];
            if (typeof insertHtml !== 'function') { window.location.href = baseUrl; return; }
            var btn = form.querySelector('button[type=submit]');
            if (btn) { btn.disabled = true; btn.dataset.origText = btn.textContent; btn.textContent = 'Cargando...'; }
            fetch(baseUrl, { credentials: 'same-origin', cache: 'no-store' })
                .then(function(resp){ if(!resp.ok) throw new Error('HTTP ' + resp.status); return resp.text(); })
                .then(function(html){ insertHtml(html); })
                .catch(function(err){ console.error('Error al limpiar pensiones:', err); })
                .finally(function(){ if (btn) { btn.disabled = false; btn.textContent = btn.dataset.origText || 'Filtrar'; } });
        });
    }
})();
</script>
