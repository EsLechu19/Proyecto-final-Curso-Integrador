<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit();
}

$nombreadmin = $_SESSION['nombre'] ?? $_SESSION['usuario'] ?? '';

// Conexión a la base de datos para obtener estadísticas
include("conexion.php");

// Consultas para el dashboard
$totalEstudiantes = $conexion->query("SELECT COUNT(*) as total FROM alumno")->fetch_assoc()['total'];
$totalApoderados = $conexion->query("SELECT COUNT(*) as total FROM apoderado")->fetch_assoc()['total'];
$totalMatriculas = $conexion->query("SELECT COUNT(*) as total FROM matricula")->fetch_assoc()['total'];
$totalPagos = $conexion->query("SELECT COUNT(*) as total FROM pago")->fetch_assoc()['total'];

// Pagos del mes actual
$pagosMes = $conexion->query("
    SELECT COUNT(*) as total 
    FROM pago 
    WHERE MONTH(fechaPago) = MONTH(CURRENT_DATE()) 
    AND YEAR(fechaPago) = YEAR(CURRENT_DATE())
")->fetch_assoc()['total'];

// Pensiones pendientes
$pensionesPendientes = $conexion->query("
    SELECT COUNT(*) as total 
    FROM pension 
    WHERE estado = 'Pendiente'
")->fetch_assoc()['total'];

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Administrador</title>
    <link rel="stylesheet" href="css/panelAdmin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
  .panel-container {
    display: flex;
    min-height: 100vh;
  }

  .menu {
    flex: 1;
    padding: 20px 0;
  }

  .menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .menu li {
    margin-bottom: 0;
  }

  .menu-item {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    width: 100%;
    border: none;
    background: none;
    font-size: 14px;
    cursor: pointer;
    text-align: left;
  }

  .menu-item:hover, .menu-item.active {
    background-color: rgba(255, 255, 255, 0.1);
    color: white;
    border-left-color: #3498db;
  }

  .menu-item i {
    margin-right: 12px;
    font-size: 18px;
    width: 24px;
    text-align: center;
  }

  .logout {
    padding: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
  }

  .btn-logout {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    background-color: #e74c3c;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 500;
    transition: background-color 0.3s ease;
    width: 100%;
  }

  .btn-logout:hover {
    background-color: #c0392b;
  }

  .btn-logout i {
    margin-right: 8px;
  }

  .main-content {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  /* Estilos responsivos */
  @media (max-width: 768px) {
    .panel-container {
      flex-direction: column;
    }
    
    .sidebar {
      width: 100%;
      height: auto;
    }
    
    .menu {
      max-height: 300px;
      overflow-y: auto;
    }
  }

  /* Estilos para el dashboard responsivo */
  .dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
  }

  @media (min-width: 1200px) {
    .dashboard-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  @media (max-width: 768px) {
    .dashboard-grid {
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 10px;
    }
  }

  .stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    border-left: 4px solid;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
  }

  .stat-card.students { border-left-color: #3498db; }
  .stat-card.parents { border-left-color: #9b59b6; }
  .stat-card.enrollments { border-left-color: #2ecc71; }
  .stat-card.payments { border-left-color: #e74c3c; }
  .stat-card.pending { border-left-color: #f39c12; }
  .stat-card.monthly { border-left-color: #1abc9c; }

  .stat-icon {
    font-size: 2em;
    margin-bottom: 12px;
    opacity: 0.8;
  }

  .stat-number {
    font-size: 1.8em;
    font-weight: 700;
    margin-bottom: 5px;
    color: #2c3e50;
  }

  .stat-label {
    font-size: 0.9em;
    color: #7f8c8d;
    font-weight: 500;
  }

  .quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 12px;
    margin-top: 25px;
  }

  .action-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 15px;
    border-radius: 8px;
    text-decoration: none;
    text-align: center;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 0.9em;
  }

  .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    color: white;
  }

  .recent-activity {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-top: 25px;
  }

  .activity-title {
    font-size: 1.2em;
    font-weight: 600;
    margin-bottom: 15px;
    color: #2c3e50;
    border-bottom: 2px solid #ecf0f1;
    padding-bottom: 8px;
  }

  .content-wrapper {
    padding: 20px;
  }

  @media (max-width: 768px) {
    .content-wrapper {
      padding: 15px;
    }
    
    .stat-card {
      padding: 15px;
    }
    
    .quick-actions {
      grid-template-columns: 1fr;
    }
  }
</style>

<script>
function insertHtml(html) {
  const contentArea = document.getElementById("content-area");
  if (!contentArea) {
    console.error("No existe #content-area");
    return;
  }
  contentArea.innerHTML = html;

  const tmp = document.createElement('div');
  tmp.innerHTML = html;

  const scripts = tmp.querySelectorAll('script');
  scripts.forEach(old => {
    const s = document.createElement('script');
    if (old.src) {
      s.src = old.src;
      s.async = false;
    } else {
      s.text = old.textContent;
    }
    document.head.appendChild(s);
    document.head.removeChild(s);
  });
}

async function loadPanelUrl(url) {
  try {
    // Mostrar indicador de carga
    document.getElementById('content-area').innerHTML = `
      <div class="loading-container">
        <div class="loading-spinner"></div>
        <p>Cargando...</p>
      </div>
    `;
    
    const resp = await fetch(url, { credentials: 'same-origin', cache: 'no-store' });
    if (!resp.ok) throw new Error('HTTP ' + resp.status);
    const html = await resp.text();
    insertHtml(html);
  } catch (err) {
    console.error('Error al cargar panel:', err);
    document.getElementById('content-area').innerHTML = `
      <div class="error-message">
        <i class="fas fa-exclamation-triangle"></i>
        <p>Error al cargar ${url}</p>
      </div>
    `;
  }
}

// Función para cargar el dashboard
function loadDashboard() {
  const contentArea = document.getElementById("content-area");
  contentArea.innerHTML = `
    <div class="dashboard-content">
      <h2 style="margin-bottom: 20px; color: #2c3e50;">Resumen General del Sistema</h2>
      
      <div class="dashboard-grid">
        <!-- Tarjeta de Estudiantes -->
        <div class="stat-card students">
          <div class="stat-icon" style="color: #3498db;">
            <i class="fas fa-user-graduate"></i>
          </div>
          <div class="stat-number"><?= $totalEstudiantes ?></div>
          <div class="stat-label">Total Estudiantes</div>
        </div>

        <!-- Tarjeta de Apoderados -->
        <div class="stat-card parents">
          <div class="stat-icon" style="color: #9b59b6;">
            <i class="fas fa-user-tie"></i>
          </div>
          <div class="stat-number"><?= $totalApoderados ?></div>
          <div class="stat-label">Apoderados Registrados</div>
        </div>

        <!-- Tarjeta de Matrículas -->
        <div class="stat-card enrollments">
          <div class="stat-icon" style="color: #2ecc71;">
            <i class="fas fa-file-alt"></i>
          </div>
          <div class="stat-number"><?= $totalMatriculas ?></div>
          <div class="stat-label">Matrículas Activas</div>
        </div>

        <!-- Tarjeta de Pagos Totales -->
        <div class="stat-card payments">
          <div class="stat-icon" style="color: #e74c3c;">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <div class="stat-number"><?= $totalPagos ?></div>
          <div class="stat-label">Pagos Realizados</div>
        </div>

        <!-- Tarjeta de Pensiones Pendientes -->
        <div class="stat-card pending">
          <div class="stat-icon" style="color: #f39c12;">
            <i class="fas fa-clock"></i>
          </div>
          <div class="stat-number"><?= $pensionesPendientes ?></div>
          <div class="stat-label">Pensiones Pendientes</div>
        </div>

        <!-- Tarjeta de Pagos del Mes -->
        <div class="stat-card monthly">
          <div class="stat-icon" style="color: #1abc9c;">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="stat-number"><?= $pagosMes ?></div>
          <div class="stat-label">Pagos Este Mes</div>
        </div>
      </div>

      <!-- Acciones Rápidas -->
      <div class="quick-actions">
        <a href="#" class="action-btn" onclick="loadPanelUrl('paneles/estudiantes.php')">
          <i class="fas fa-user-graduate"></i>
          Gestionar Estudiantes
        </a>
        <a href="#" class="action-btn" onclick="loadPanelUrl('paneles/matriculas.php')">
          <i class="fas fa-file-alt"></i>
          Ver Matrículas
        </a>
        <a href="#" class="action-btn" onclick="loadPanelUrl('paneles/pensiones.php')">
          <i class="fas fa-money-bill-wave"></i>
          Gestionar Pensiones
        </a>
        <a href="#" class="action-btn" onclick="loadPanelUrl('paneles/pagos.php')">
          <i class="fas fa-search-dollar"></i>
          Ver Pagos
        </a>
      </div>

      <!-- Actividad Reciente -->
      <div class="recent-activity">
        <div class="activity-title">
          <i class="fas fa-history"></i> Resumen del Sistema
        </div>
        <p style="color: #7f8c8d; line-height: 1.6;">
          Bienvenido al sistema de gestión escolar. Desde este dashboard puedes acceder rápidamente 
          a todas las funcionalidades del sistema y monitorear el estado general de estudiantes, 
          matrículas, pensiones y pagos.
        </p>
        <p style="color: #7f8c8d; line-height: 1.6; margin-top: 10px;">
          Utiliza el menú lateral para navegar entre las diferentes secciones o los botones de 
          acciones rápidas para acceder directamente a las funciones más utilizadas.
        </p>
      </div>
    </div>
  `;
}

document.addEventListener("click", e => {
  const t = e.target;

  if (t.classList.contains("del")) {
    if (confirm("¿Está seguro de que desea eliminar este registro?")) {
      fetch(`paneles/acciones.php?tipo=${t.dataset.tipo}&id=${t.dataset.id}&del=1`, { credentials: 'same-origin' })
        .then(r => {
          if (!r.ok) throw new Error('Eliminar falló');
          const tipo = t.dataset.tipo;
          let panel = 'estudiantes';
          if (tipo === 'matricula') panel = 'matriculas';
          if (tipo === 'pension') panel = 'pensiones';
          return loadPanelUrl(`paneles/${panel}.php`);
        })
        .catch(err => {
          console.error(err);
          alert('Error al eliminar. Revisa la consola.');
        });
    }
  }

  if (t.classList.contains("edit")) {
    const tipo = t.dataset.tipo;
    const id = t.dataset.id;
    const url = `paneles/acciones.php?tipo=${encodeURIComponent(tipo)}&id=${encodeURIComponent(id)}&edit=1`;
    fetch(url, { credentials: 'same-origin' })
      .then(r => {
        if (!r.ok) throw new Error('Error al obtener formulario');
        return r.text();
      })
      .then(html => insertHtml(html))
      .catch(err => {
        console.error(err);
        alert('No se pudo cargar el formulario de edición. Revisa la consola.');
      });
  }
});
</script>

<body>
    <div class="panel-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="admin-info">
                    <div class="admin-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="admin-details">
                        <h2><?= htmlspecialchars($nombreadmin) ?></h2>
                        <p>Administrador</p>
                    </div>
                </div>
            </div>
<!-- MENU -->
            <nav class="menu">
                <ul>
                    <li>
                        <button class="menu-item active" onclick="loadDashboard()">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </button>
                    </li>
                    <li>
                        <a href="#" class="menu-item" data-target="crear_admin">
                            <i class="fas fa-user-plus"></i>
                            <span>Añadir administrador</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="menu-item" data-target="estudiantes">
                            <i class="fas fa-user-graduate"></i>
                            <span>Estudiantes</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="menu-item" data-target="matriculas">
                            <i class="fas fa-file-alt"></i>
                            <span>Matrículas</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="menu-item" data-target="pensiones">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Pensiones</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="menu-item" data-target="pagos">
                            <i class="fas fa-search-dollar"></i>
                            <span>Pagos</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="menu-item" data-target="administradores">
                            <i class="fas fa-users-cog"></i>
                            <span>Administradores</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="logout">
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Panel del Administrador</h1>
                <div class="header-actions">
                </div>
            </header>
            
            <div class="content-wrapper">
                <div id="content-area">
                    <!-- El dashboard se carga aquí por defecto -->
                </div>   
            </div>
        </main>
    </div>

<script>
  // Cargar dashboard al iniciar
  document.addEventListener('DOMContentLoaded', function() {
    loadDashboard();
  });

  const menuItems = document.querySelectorAll('.menu-item');
  menuItems.forEach(item => {
    item.addEventListener('click', e => {
      if (item.getAttribute('data-target')) {
        e.preventDefault();
        const target = item.getAttribute('data-target');
        
        // Actualizar estado activo del menú
        menuItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        
        loadPanelUrl(`paneles/${target}.php`);
      }
    });
  });
</script>
</body>
</html>