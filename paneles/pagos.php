<?php
include("../conexion.php");

// Filtros que ingresa el administrador
$apellido = trim($_GET['apellido'] ?? '');
$grado    = trim($_GET['grado'] ?? '');
$anio     = trim($_GET['anio'] ?? '');
$estado   = trim($_GET['estado'] ?? '');

// Construimos la consulta de forma dinámica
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

$condiciones = [];

// Filtro por apellido del apoderado (busca dentro del nombre completo)
if ($apellido !== '') {
    $apellidoEsc = $conexion->real_escape_string($apellido);
    $condiciones[] = "ap.nombre LIKE '%{$apellidoEsc}%'";
}

// Filtro por grado del alumno
if ($grado !== '') {
    $gradoEsc = $conexion->real_escape_string($grado);
    $condiciones[] = "al.grado = '{$gradoEsc}'";
}

// Filtro por año (tomado del año de la matrícula)
if ($anio !== '') {
    $anioInt = intval($anio);
    $condiciones[] = "YEAR(m.fecha) = {$anioInt}";
}


if (!empty($condiciones)) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}

$sql .= " GROUP BY ap.nombre, al.nombre, al.nivel, al.grado, YEAR(m.fecha)";

// Filtrado por estado según la deuda calculada (HAVING sobre la agregación)
if ($estado !== '') {
    if ($estado === 'deuda') {
        $sql .= " HAVING deuda_total > 0";
    } elseif ($estado === 'completado') {
        $sql .= " HAVING deuda_total = 0";
    }
}

$sql .= " ORDER BY ap.nombre, al.nombre";

$result = $conexion->query($sql);
?>

<h2>Consulta de pagos por Apoderado</h2>

<form id="filtroPagos" method="GET" action="/TPW/paneles/pagos.php" style="margin-bottom: 15px;">
    <label>Nombre del apoderado:</label>
    <input type="text" name="apellido" value="<?= htmlspecialchars($apellido) ?>" placeholder="Ej: García">

    <label style="margin-left:10px;">Grado:</label>
    <input type="text" name="grado" value="<?= htmlspecialchars($grado) ?>" placeholder="Ej: 3°">

    <label style="margin-left:10px;">Año:</label>
    <input type="number" name="anio" value="<?= htmlspecialchars($anio) ?>" placeholder="Ej: 2025" style="width:90px;">

    <label style="margin-left:10px;">Estado:</label>
    <select name="estado">
        <option value="" <?= $estado === '' ? 'selected' : '' ?>>Todos</option>
        <option value="deuda" <?= $estado === 'deuda' ? 'selected' : '' ?>>En deuda</option>
        <option value="completado" <?= $estado === 'completado' ? 'selected' : '' ?>>Completado</option>
    </select>

    <button type="submit" style="background-color:green; color:white; margin-left:8px;">Filtrar</button>
    <button type="button" id="resetPagos" style="margin-left:8px;">Limpiar</button>
    <button type="button" id="genPdfPagos" style="background-color:#0b5; color:white; margin-left:8px;">Generar PDF</button>
</form>

<?php if (!$result): ?>
    <p style="color:red;">Error en la consulta: <?= htmlspecialchars($conexion->error) ?></p>
<?php else: ?>
<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse; font-size:14px;">
    <thead style="background:#f0f0f0;">
        <tr>
            <th>Apoderado</th>
            <th>Alumno</th>
            <th>Nivel</th>
            <th>Grado</th>
            <th>Año</th>
            <th>Estado</th>
            <th>Deuda (S/.)</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows === 0): ?>
            <tr>
                <td colspan="7" style="text-align:center;">No se encontraron registros con esos filtros.</td>
            </tr>
        <?php else: ?>
            <?php while ($row = $result->fetch_assoc()): 
                $deuda = floatval($row['deuda_total']);
                $estadoTexto = $deuda > 0 ? 'En Deuda' : 'Completado';
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['apoderado']) ?></td>
                    <td><?= htmlspecialchars($row['alumno']) ?></td>
                    <td><?= htmlspecialchars($row['nivel']) ?></td>
                    <td><?= htmlspecialchars($row['grado']) ?></td>
                    <td><?= htmlspecialchars($row['anio'] ?? '-') ?></td>
                    <td style="color: <?= $deuda > 0 ? 'red' : 'green' ?>; font-weight:bold;">
                        <?= $estadoTexto ?>
                    </td>
                    <td><?= number_format($deuda, 2) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php endif; ?>

<script>
(function(){
    var form = document.getElementById('filtroPagos');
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
            .catch(function(err){ console.error('Error al filtrar pagos:', err); })
            .finally(function(){ if (btn) { btn.disabled = false; btn.textContent = btn.dataset.origText || 'Filtrar'; } });
    });

    // Botón Limpiar: restaura inputs y recarga el panel sin parámetros
    var resetBtn = document.getElementById('resetPagos');
    if (resetBtn) {
        resetBtn.addEventListener('click', function(){
            // limpiar valores del formulario
            Array.from(form.elements).forEach(function(el){
                if (!el.name) return;
                if (el.type === 'button' || el.type === 'submit') return;
                if (el.tagName.toLowerCase() === 'select') el.selectedIndex = 0;
                else el.value = '';
            });

            // determinar URL base (sin query string)
            var baseUrl = (form.getAttribute('action') || window.location.pathname).split('?')[0];

            if (typeof insertHtml !== 'function') {
                // fuera del panel: redirigir al URL limpio
                window.location.href = baseUrl;
                return;
            }

            // embebido: fetch y reemplazar contenido
            var btn = form.querySelector('button[type=submit]');
            if (btn) { btn.disabled = true; btn.dataset.origText = btn.textContent; btn.textContent = 'Cargando...'; }

            fetch(baseUrl, { credentials: 'same-origin', cache: 'no-store' })
                .then(function(resp){ if(!resp.ok) throw new Error('HTTP ' + resp.status); return resp.text(); })
                .then(function(html){ insertHtml(html); })
                .catch(function(err){ console.error('Error al limpiar filtros de pagos:', err); })
                .finally(function(){ if (btn) { btn.disabled = false; btn.textContent = btn.dataset.origText || 'Filtrar'; } });
        });
    }
})();
</script>

<script>
// Generar PDF desde el panel: abre el endpoint en nueva pestaña con los filtros actuales
(function(){
    var btn = document.getElementById('genPdfPagos');
    if (!btn) return;
    btn.addEventListener('click', function(){
        var form = document.getElementById('filtroPagos');
        if (!form) return;
        var params = new URLSearchParams(new FormData(form)).toString();
        var url = '/TPW/paneles/reporte_pagos_admin.php' + (params ? ('?' + params) : '');
        window.open(url, '_blank');
    });
})();
</script>
