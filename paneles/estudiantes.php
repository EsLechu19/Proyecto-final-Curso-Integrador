<?php
include("../conexion.php");

// Si se envía formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_id'])) {
    $id = intval($_POST['editar_id']);
    $codigo = $_POST['codigoAlumno'];
    $nombre = $_POST['nombre'];
    $nivel = $_POST['nivel'];
    $grado = $_POST['grado'];
    $apoderadoId = intval($_POST['apoderadoId']);

    $sql = "UPDATE alumno SET codigoAlumno=?, nombre=?, nivel=?, grado=?, apoderadoId=? WHERE idAlumno=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssiii", $codigo, $nombre, $nivel, $grado, $apoderadoId, $id);
    $stmt->execute();
}

// Si se pide eliminar
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM alumno WHERE idAlumno=$id");
}

// Filtros (GET)
$apellido = trim($_GET['apellido'] ?? '');
$grado = trim($_GET['grado'] ?? '');
$anio = trim($_GET['anio'] ?? '');

// Construir consulta dinámica para aplicar filtros similares a paneles/pagos.php
$sql = "SELECT a.idAlumno, a.codigoAlumno, a.nombre, a.nivel, a.grado, a.apoderadoId, ap.nombre AS apoderado
        FROM alumno a
        LEFT JOIN apoderado ap ON a.apoderadoId = ap.idApoderado
        LEFT JOIN matricula m ON a.idAlumno = m.alumnoId
        ";

$condiciones = [];
if ($apellido !== '') {
    $apellidoEsc = $conexion->real_escape_string($apellido);
    $condiciones[] = "ap.nombre LIKE '%{$apellidoEsc}%'";
}
if ($grado !== '') {
    $gradoEsc = $conexion->real_escape_string($grado);
    $condiciones[] = "a.grado = '{$gradoEsc}'";
}
if ($anio !== '') {
    $anioInt = intval($anio);
    $condiciones[] = "YEAR(m.fecha) = {$anioInt}";
}

if (!empty($condiciones)) {
    $sql .= " WHERE " . implode(' AND ', $condiciones);
}

// Agrupar por alumno para evitar duplicados si hay varias matrículas
$sql .= " GROUP BY a.idAlumno, a.codigoAlumno, a.nombre, a.nivel, a.grado, a.apoderadoId, ap.nombre";

$resultado = $conexion->query($sql);
?>

<h2>Gestión de Estudiantes</h2>

<form id="filtroEstudiantes" method="GET" action="/TPW/paneles/estudiantes.php" style="margin-bottom:15px;">
    <label>Nombre del apoderado:</label>
    <input type="text" name="apellido" value="<?= htmlspecialchars($apellido) ?>" placeholder="Ej: García">

    <label style="margin-left:10px;">Grado:</label>
    <input type="text" name="grado" value="<?= htmlspecialchars($grado) ?>" placeholder="Ej: 3°">

    <label style="margin-left:10px;">Año:</label>
    <input type="number" name="anio" value="<?= htmlspecialchars($anio) ?>" placeholder="Ej: 2025" style="width:90px;">

    <button type="submit" style="background-color:green; color:white; margin-left:8px;">Filtrar</button>
    <button type="button" id="resetEstudiantes" style="margin-left:8px;">Limpiar</button>
</form>

<table>
    <tr>
        <th>Apoderado</th>
        <th>Código</th>
        <th>Alumno</th>
        <th>Nivel</th>
        <th>Grado</th>
        <th>Acciones</th>
    </tr>

    <?php while($fila = $resultado->fetch_assoc()): ?>
    <tr>
        <td><?= $fila['apoderado'] ?: '—' ?></td>
        <td><?= $fila['codigoAlumno'] ?></td>
        <td><?= $fila['nombre'] ?></td>
        <td><?= $fila['nivel'] ?></td>
        <td><?= $fila['grado'] ?></td>
        <td>
            <button class="edit" data-tipo="alumno" data-id="<?= $fila['idAlumno'] ?>">Editar</button>
            <button class="del" data-tipo="alumno" data-id="<?= $fila['idAlumno'] ?>">Eliminar</button>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<div id="form-editar" style="margin-top:20px; display:none;">
    <h3>Editar Alumno</h3>
    <form method="POST">
        <input type="hidden" name="editar_id" id="editar_id">
        <label>Código:</label><br>
        <input type="text" name="codigoAlumno" id="codigoAlumno"><br>
        <label>Nombre:</label><br>
        <input type="text" name="nombre" id="nombre"><br>
        <label>Nivel:</label><br>
        <input type="text" name="nivel" id="nivel"><br>
        <label>Grado:</label><br>
        <input type="text" name="grado" id="grado"><br>
        <label>ID Apoderado:</label><br>
        <input type="number" name="apoderadoId" id="apoderadoId"><br><br>
        <button type="submit">Guardar</button>
        <button type="button" onclick="cancelarEdicion()">Cancelar</button>
    </form>
</div>

<script>
(function(){
    var form = document.getElementById('filtroEstudiantes');
    if (!form) return;

    form.addEventListener('submit', function(e){
        if (typeof insertHtml !== 'function') return; // permitir submit normal si no está embebido
        e.preventDefault();
        var params = new URLSearchParams(new FormData(form)).toString();
        var url = form.getAttribute('action') || window.location.pathname;

        var btn = form.querySelector('button[type=submit]');
        if (btn) { btn.disabled = true; btn.dataset.origText = btn.textContent; btn.textContent = 'Cargando...'; }

        fetch(url + (params ? ('?' + params) : ''), { credentials: 'same-origin', cache: 'no-store' })
            .then(function(resp){ if(!resp.ok) throw new Error('HTTP ' + resp.status); return resp.text(); })
            .then(function(html){ insertHtml(html); })
            .catch(function(err){ console.error('Error al filtrar estudiantes:', err); })
            .finally(function(){ if (btn) { btn.disabled = false; btn.textContent = btn.dataset.origText || 'Filtrar'; } });
    });

    var resetBtn = document.getElementById('resetEstudiantes');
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
                .catch(function(err){ console.error('Error al limpiar estudiantes:', err); })
                .finally(function(){ if (btn) { btn.disabled = false; btn.textContent = btn.dataset.origText || 'Filtrar'; } });
        });
    }
})();
</script>

