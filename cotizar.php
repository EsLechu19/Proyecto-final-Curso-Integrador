<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registro de Alumno</title>
	<link rel="stylesheet" href="css/cotizar.css">
</head>
<body>
	<!-- HEADER DEL ENCABEZADO -->
	<div class="container__header">
		<div class="logo">
			<a href="index.php">
				<img src="imagenes/School/logo_M.jpg" alt="">
			</a>
			<p>I.E.P MARIA MONTESSORI DE HUARAL</p>
		</div>
		
		<div class="menu">	
			<nav class="navbar">
				<ul>
					<li><a href="index.php">Inicio</a></li>
					<li><a href="nosotros.php">Nosotros</a></li>
					<li><a href="contactenos.php">Contactos</a></li>
				</ul>
			</nav>

			<a href="login.php" class="btn__quote">Iniciar sesión</a>
		  
			<div class="SocialMedia">
				<a href="https://www.facebook.com/IE80003AAC">
					<img src="imagenes/Social Media/facebook.png" alt="">
				</a>
				<a href="https://www.instagram.com/andres_avelinocaceres/">
					<img src="imagenes/Social Media/instagram.png" alt="">
				</a>
			</div>
		</div>
	</div>

	<!-- REGISTRO DE ALUMNOS -->
	<h1>COMPLETE EL FORMULARIO</h1>	
	<form action="registrarMatricula.php" method="POST" enctype="multipart/form-data">
		<h2>Datos del Apoderado</h2>

		<div class="input-row">
			<input type="text" name="nombre_apoderado" placeholder="Nombre completo" required>
			<input type="text" name="dni_apoderado" placeholder="DNI" pattern="\d{8}" required>
		</div>

		<div class="input-row">
			<input type="text" name="telefono_apoderado" placeholder="Celular" pattern="\d{9}" required>
			<input type="email" name="correo_apoderado" placeholder="Correo" required>
		</div>

		<div class="input-row">
			<input type="file" name="archivo_apoderado" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="width:100%;">
		</div>
		<p style="font-size:13px;color:#555;margin-top:4px;margin-bottom:18px;">
			(Opcional) Puede adjuntar un archivo relacionado a la matrícula.
		</p>

		<h2>Datos del Alumno</h2>

		<div class="input-row">
			<input type="text" name="nombre_alumno" placeholder="Nombre completo" required>
			<input type="text" name="dni_alumno" placeholder="DNI" pattern="\d{8}" required>
		</div>

		<p>Fecha de nacimiento</>
		<input type="date" name="fecha_nacimiento" required>

		<div class="input-row">
			<select name="nivel" required>
				<option value="">Seleccione nivel</option>
				<option value="Inicial">Inicial</option>
				<option value="Primaria">Primaria</option>
				<option value="Secundaria">Secundaria</option>
			</select>

			<select name="grado" required>
				<option value="">Seleccione grado</option>
				<option value="1ro">1ro</option>
				<option value="2do">2do</option>
				<option value="3ro">3ro</option>
				<option value="4to">4to</option>
				<option value="5to">5to</option>
			</select>
		</div>

		<button type="submit">Registrar Matrícula</button>
	</form>

	<!-- FOOTER MEJORADO -->
<footer class="footer">
	<div class="footer-content">
		<div class="footer-section">
			<div class="footer-logo">
				<img src="imagenes/School/logo_M.jpg" alt="Logo I.E.P María Montessori">
				<div class="footer-logo-text">I.E.P MARIA MONTESSORI DE HUARAL</div>
			</div>
			<div class="footer-about">
				<p>Institución educativa comprometida con la formación integral de nuestros estudiantes, brindando educación de calidad con valores y crecimiento personal.</p>
			</div>
		</div>

		<div class="footer-section">
			<h3 class="footer-title">Información de Contacto</h3>
			<div class="footer-contact">
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-map-marker-alt"></i>
					</div>
					<span>HUARAL - LIMA, PERÚ</span>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-phone"></i>
					</div>
					<span>Consultas al WhatsApp: 973-794-729</span>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-envelope"></i>
					</div>
					<span>mariamontessori200@gmail.com</span>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-clock"></i>
					</div>
					<span>Lun - Vie: 7:00 AM - 4:00 PM</span>
				</div>
			</div>
		</div>

		<div class="footer-section">
			<h3 class="footer-title">Enlaces Rápidos</h3>
			<div class="footer-contact">
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-chevron-right"></i>
					</div>
					<a href="index.php" style="color: #e0e0e0; text-decoration: none;">Inicio</a>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-chevron-right"></i>
					</div>
					<a href="nosotros.php" style="color: #e0e0e0; text-decoration: none;">Nosotros</a>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-chevron-right"></i>
					</div>
					<a href="contactenos.php" style="color: #e0e0e0; text-decoration: none;">Contactos</a>
				</div>
				<div class="contact-item">
					<div class="contact-icon">
						<i class="fas fa-chevron-right"></i>
					</div>
					<a href="login.php" style="color: #e0e0e0; text-decoration: none;">Iniciar Sesión</a>
				</div>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="footer-copyright">
			&copy; 2025 I.E.P MARIA MONTESSORI DE HUARAL - Todos los derechos reservados
		</div>
	</div>
</footer>
</body>
</html>