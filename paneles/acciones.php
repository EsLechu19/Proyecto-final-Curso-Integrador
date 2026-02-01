<?php
include("../conexion.php");
$tipo = $_GET['tipo'] ?? $_POST['tipo'] ?? '';
$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);

$map = [
    'alumno'    => ['tabla' => 'alumno',    'idcol' => 'idAlumno'],
    'matricula' => ['tabla' => 'matricula', 'idcol' => 'idMatricula'],
    'pension'   => ['tabla' => 'pension',   'idcol' => 'idPension'],
];

if (!isset($map[$tipo])) {
    if (isset($_GET['del'])) exit("error: tipo inválido");
    exit("Tipo no válido");
}

$tabla = $map[$tipo]['tabla'];
$idcol = $map[$tipo]['idcol'];

// === ELIMINAR ===
if (isset($_GET['del'])) {
    if ($id <= 0) exit("error: id inválido");
    $sql = "DELETE FROM {$tabla} WHERE {$idcol} = $id";
    if ($conexion->query($sql)) exit("ok");
    exit("error al eliminar");
}

// ===  FORMULARIO DE EDICIÓN ===
if (isset($_GET['edit'])) {
    $res = $conexion->query("SELECT * FROM {$tabla} WHERE {$idcol} = $id");
    if (!$res || !$res->num_rows) exit("Registro no encontrado");
    $row = $res->fetch_assoc();

    $apoderadoNombre = '';
    $alumnoNombre = '';

    // Obtener nombres relacionados
    if (isset($row['apoderadoId'])) {
        $r = $conexion->query("SELECT nombre FROM apoderado WHERE idApoderado = " . intval($row['apoderadoId']));
        $apoderadoNombre = $r && $r->num_rows ? $r->fetch_assoc()['nombre'] : '';
    }
    if (isset($row['alumnoId'])) {
        $r = $conexion->query("SELECT nombre FROM alumno WHERE idAlumno = " . intval($row['alumnoId']));
        $alumnoNombre = $r && $r->num_rows ? $r->fetch_assoc()['nombre'] : '';
    }

    echo "<div class='edit-form-container'>
            <h2>Editar " . ucfirst($tipo) . "</h2>
            <form method='POST' action='paneles/acciones.php' class='edit-form'>
                <input type='hidden' name='tipo' value='{$tipo}' />
                <input type='hidden' name='id' value='{$id}' />";

    // ==== CASO ALUMNO ====
    if ($tipo === 'alumno') {
        echo "<div class='form-group'>
                <label>Nombre del Apoderado</label>
                <input value='".htmlspecialchars($apoderadoNombre)."' readonly class='readonly-input'>
                <input type='hidden' name='apoderadoId' value='".intval($row['apoderadoId'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Código</label>
                <input name='codigoAlumno' value='".htmlspecialchars($row['codigoAlumno'])."' readonly class='readonly-input'>
              </div>";

        echo "<div class='form-group'>
                <label>Nombre</label>
                <input name='nombre' value='".htmlspecialchars($row['nombre'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Nivel</label>
                <input name='nivel' value='".htmlspecialchars($row['nivel'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Grado</label>
                <input name='grado' value='".htmlspecialchars($row['grado'])."'>
              </div>";
    }

    // ==== CASO MATRÍCULA ====
    if ($tipo === 'matricula') {
        echo "<div class='form-group'>
                <label>ID Alumno</label>
                <input value='".intval($row['alumnoId'])."' readonly class='readonly-input'>
                <input type='hidden' name='alumnoId' value='".intval($row['alumnoId'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Nombre del Alumno</label>
                <input value='".htmlspecialchars($alumnoNombre)."' readonly class='readonly-input'>
              </div>";

        echo "<div class='form-group'>
                <label>Fecha</label>
                <input type='date' name='fecha' value='".htmlspecialchars($row['fecha'])."' readonly class='readonly-input'>
              </div>";

        echo "<div class='form-group'>
                <label>Monto</label>
                <input type='number' step='0.01' name='monto' value='".htmlspecialchars($row['monto'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Estado</label>
                <input name='estado' value='".htmlspecialchars($row['estado'])."'>
              </div>";
    }

    // ==== CASO PENSIÓN ====
    if ($tipo === 'pension') {
        echo "<div class='form-group'>
                <label>ID Matrícula</label>
                <input value='".intval($row['matriculaId'])."' readonly class='readonly-input'>
                <input type='hidden' name='matriculaId' value='".intval($row['matriculaId'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Mes</label>
                <input name='mes' value='".htmlspecialchars($row['mes'])."' readonly class='readonly-input'>
              </div>";

        echo "<div class='form-group'>
                <label>Monto</label>
                <input type='number' step='0.01' name='monto' value='".htmlspecialchars($row['monto'])."'>
              </div>";

        echo "<div class='form-group'>
                <label>Estado</label>
                <input name='estado' value='".htmlspecialchars($row['estado'])."'>
              </div>";
    }

    echo "<div class='form-buttons'>
            <button class='btn-guardar'>Guardar</button>
            <button type='button' class='btn-cancelar' id='btn-cancelar'>Cancelar</button>
          </div>
        </form>
      </div>";

    // Botón cancelar: cargar el panel correspondiente en #content-area (document o parent)
    $panelFiles = [
        'alumno'    => 'estudiantes.php',
        'matricula' => 'matriculas.php',
        'pension'   => 'pensiones.php'
    ];
    $panelFileName = isset($panelFiles[$tipo]) ? $panelFiles[$tipo] : "{$tipo}.php";

    echo "<script>
    (function(){
      const panelFile = " . json_encode($panelFileName) . ";
      const btn = document.getElementById('btn-cancelar');
      if(!btn) return;
      btn.addEventListener('click', async function(e){
        e.preventDefault();
        try {
          // Determinar la raíz de la app (ej: '/TPW') usando el primer segmento de la ruta.
          const appRootSegment = window.location.pathname.split('/')[1];
          const base = appRootSegment ? '/' + appRootSegment : '';
          const url = base + '/paneles/' + panelFile;

          const resp = await fetch(url, { cache: 'no-store' });
          if(!resp.ok) throw new Error('HTTP ' + resp.status);
          const html = await resp.text();

          const findAndSet = function(doc){
            const area = doc.getElementById('content-area');
            if(!area) return false;
            area.innerHTML = html;

            // Ejecutar scripts inline del HTML cargado (si los hay)
            const scripts = area.querySelectorAll('script');
            scripts.forEach(old => {
              const s = document.createElement('script');
              if (old.src) s.src = old.src;
              s.text = old.textContent;
              document.head.appendChild(s);
              document.head.removeChild(s);
            });
            return true;
          };

          if(findAndSet(document)) return;
          if(window.parent && window.parent !== window && findAndSet(window.parent.document)) return;
          if(window.top && window.top !== window && findAndSet(window.top.document)) return;

          console.error('No se encontró #content-area en document/parent/top.');
        } catch(err) {
          console.error('Error al cargar panel:', err);
          alert('No se pudo cargar el panel. Revisa la consola.');
        }
      });
    })();
    </script>";

    exit;
}

// === GUARDAR CAMBIOS ===
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_post = $_POST['tipo'] ?? '';
    $id_post = intval($_POST['id'] ?? 0);
    if (!isset($map[$tipo_post]) || $id_post <= 0) {
        echo "<script>alert('Datos inválidos');history.back();</script>";
        exit;
    }

    $tabla_post = $map[$tipo_post]['tabla'];
    $idcol_post = $map[$tipo_post]['idcol'];

    $sets = [];
    foreach ($_POST as $k => $v) {
        if (in_array($k, ['tipo', 'id'])) continue;
        $v_safe = $conexion->real_escape_string($v);
        $sets[] = "`$k` = '$v_safe'";
    }

    if (!empty($sets)) {
        $sql = "UPDATE {$tabla_post} SET " . implode(", ", $sets) . " WHERE {$idcol_post} = $id_post";
        $conexion->query($sql);
    }

    echo "<script>alert('✅ Registro actualizado correctamente');location='../admin_panel.php';</script>";
    exit;
}
?>
