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

// Consultar datos
$resultado = $conexion->query("
    SELECT a.idAlumno, a.codigoAlumno, a.nombre, a.nivel, a.grado, 
           a.apoderadoId, ap.nombre AS apoderado
    FROM alumno a
    LEFT JOIN apoderado ap ON a.apoderadoId = ap.idApoderado
");
?>

<h2>Gestión de Estudiantes</h2>

<table>
    <tr>
        <th>ID Alumno</th>
        <th>Apoderado</th>
        <th>Código</th>
        <th>Nombre</th>
        <th>Nivel</th>
        <th>Grado</th>
        <th>Acciones</th>
    </tr>

    <?php while($fila = $resultado->fetch_assoc()): ?>
    <tr>
        <td><?= $fila['idAlumno'] ?></td>
        <td><?= $fila['apoderado'] ?: '—' ?></td>
        <td><?= $fila['codigoAlumno'] ?></td>
        <td><?= $fila['nombre'] ?></td>
        <td><?= $fila['nivel'] ?></td>
        <td><?= $fila['grado'] ?></td>
        <td>
            <button class="btn-ver" data-id="<?= $fila['idAlumno'] ?>">Ver Datos</button>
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

<!-- Modal para ver datos completos -->
<div id="modal-estudiante" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
    <div style="background-color: white; margin: 5% auto; padding: 20px; border-radius: 5px; width: 80%; max-width: 500px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>Datos Completos del Estudiante</h3>
            <span style="cursor: pointer; font-size: 20px;" onclick="cerrarModal()">&times;</span>
        </div>
        <div id="modal-content">
            <!-- Los datos se cargarán aquí -->
        </div>
    </div>
</div>

<script>
// Función para cancelar edición (existente)
function cancelarEdicion() {
    document.getElementById('form-editar').style.display = 'none';
}

// Funciones para el modal de ver datos
function cerrarModal() {
    document.getElementById('modal-estudiante').style.display = 'none';
}

// Manejar clicks en botones "Ver Datos"
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-ver')) {
        const studentId = e.target.getAttribute('data-id');
        cargarDatosEstudiante(studentId);
    }
});

function cargarDatosEstudiante(id) {
    const modal = document.getElementById('modal-estudiante');
    const modalContent = document.getElementById('modal-content');
    
    // Mostrar loading
    modalContent.innerHTML = 'Cargando datos...';
    modal.style.display = 'block';
    
    // Hacer petición AJAX para obtener los datos - RUTA CORREGIDA
    fetch(`paneles/ver_estudiante.php?id=${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.text();
        })
        .then(html => {
            modalContent.innerHTML = html;
        })
        .catch(error => {
            modalContent.innerHTML = 'Error al cargar los datos: ' + error.message;
            console.error('Error:', error);
        });
}

// Cerrar modal al hacer click fuera
window.onclick = function(event) {
    const modal = document.getElementById('modal-estudiante');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
<?php
include("../conexion.php");

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    die("ID inválido");
}

// Consulta para obtener los datos de UN SOLO estudiante
$sql = "SELECT 
            a.*,
            ap.nombre as apoderado_nombre,
            ap.dni as apoderado_dni,
            ap.telefono as apoderado_telefono,
            ap.email as apoderado_email,
            ap.direccion as apoderado_direccion
        FROM alumno a
        LEFT JOIN apoderado ap ON a.apoderadoId = ap.idApoderado
        WHERE a.idAlumno = ?";  // ← Aquí se filtra por ID

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);  // ← Aquí se pasa el ID específico
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Estudiante no encontrado";
    exit;
}

$estudiante = $result->fetch_assoc();  // ← Solo obtiene UN registro
?>

<h4>Información del Estudiante</h4>
<p><strong>Código:</strong> <?= htmlspecialchars($estudiante['codigoAlumno'] ?? 'No asignado') ?></p>
<p><strong>Nombre:</strong> <?= htmlspecialchars($estudiante['nombre']) ?></p>
<p><strong>Nivel:</strong> <?= htmlspecialchars($estudiante['nivel']) ?></p>
<p><strong>Grado:</strong> <?= htmlspecialchars($estudiante['grado']) ?></p>

<h4>Información del Apoderado</h4>
<p><strong>Nombre:</strong> <?= htmlspecialchars($estudiante['apoderado_nombre'] ?? 'No asignado') ?></p>
<p><strong>DNI:</strong> <?= htmlspecialchars($estudiante['apoderado_dni'] ?? 'No registrado') ?></p>
<p><strong>Teléfono:</strong> <?= htmlspecialchars($estudiante['apoderado_telefono'] ?? 'No registrado') ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($estudiante['apoderado_email'] ?? 'No registrado') ?></p>
<p><strong>Dirección:</strong> <?= htmlspecialchars($estudiante['apoderado_direccion'] ?? 'No registrada') ?></p>