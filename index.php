<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>I.E.P MARIA MONTESSORI DE HUARAL</title>
	<link rel="stylesheet" href="css/index1.css">

	<script src="https://kit.fontawesome.com/d84461dcdc.js" crossorigin="anonymous"></script>


</head>
<!-- HORA DE INGRESO A LA PÁGINA -->
<script type="text/javascript">
    const dia = ["domingo","lunes","martes","miércoles","jueves","viernes","sábado"];

    const fec = new Date();
    let sal = "Buenos días 😁";
    if ([13,14,15,16,17,18].includes(fec.getHours())) {
        sal = "Buenas tardes 😌";
    } else if ([19,20,21,22,23].includes(fec.getHours())) {
        sal = "Buenas noches 🌙";
    }

    window.addEventListener("DOMContentLoaded", () => {
        const modal = document.getElementById("bienvenida");
        const closeBtn = document.getElementById("cerrando");

        document.getElementById("bienvenidaText").textContent = sal;
        document.getElementById("bienvenidaDate").textContent =
            "Hoy es " + dia[fec.getDay()] + " " + fec.toLocaleDateString();

        modal.style.visibility = "visible";
        modal.style.opacity = "1";

        closeBtn.addEventListener("click", () => {
            modal.style.opacity = "0";
            setTimeout(() => {
                modal.style.visibility = "hidden";
            }, 300);
        });
    });
</script>
<body>
<div id="bienvenida">
	<div class="bienvenida-box">
		<button id="cerrando"><&times;</button>
		<h2 class="bienvenida-title" id="bienvenidaText"></h2>
		<div class="bienvenida-line"></div>
		<p class="bienvenida-date" id="bienvenidaDate"></p>
	</div>
</div>
<!-- HEADER DEL ENCABEZADO -->
<head>
	<div class ="container__header">
		<div class="logo">
			<a href="index.php">
				<img src="imagenes/School/logo_M.jpg" alt="">
			</a>
			<p>  I.E.P MARIA MONTESSORI DE HUARAL</p>
		</div>
		
		<div class="menu">	
            <nav class="navbar">
            	<ul>
            		<li><a href="index.php">Inicio</a></li>
            		<li><a href="nosotros.php">Nosotros</a></li>
            		<li><a href="contactenos.php">Contactos</a></li>
            	</ul>
            </nav>

            <a href="cotizar.php" class="btn__quote">Matricular</a>
            <a href="login.php" class="btn__quote">Iniciar sesión</a>
          
            <div class="SocialMedia">
            	<a href="https://www.facebook.com/maria.montessori.104855">
            		<img src="imagenes/Social Media/facebook.png" alt="">
            	</a>
            	<a href="https://www.instagram.com/mariamontessori_huaral/">
            		<img src="imagenes/Social Media/instagram.png" alt="">
            	</a>
            </div>
 		</div>
	</div>
</head>
<main>
       <!-- INICIO -->
       <!-- PORTADA DE INICIO -->
       <div class="container__cover div__offset">
       	<div class="cover">
       		<section class="text__cover">
       			<h1>I.E.P MARIA MONTESSORI DE HUARAL</h1>
       			<p>EDUCACIÓN CON VALORES Y CRECIMIENTO PERSONAL PARA BRINDARLE UNA EDUCACIÓN ADECUADA A TODOS LOS NIÑOS DE LA CASA.</p>
       		</section>
       		<section class="image__cover">
       			<img src="imagenes/School/Portada.jpg" alt="">
       		</section>
       	</div>
       </div>

	<!-- EVENTOS DESTACADOS -->
	<div class="container__event container__card-primary">
		<div class="event card__primary">
			<div class="text__event text__card-primary">
				<p>LO QUE SE VA A LOGRAR</p>
				<h1>EVENTOS DESTACADOS</h1>
			</div>
		<div class="container__event container__box-cardPrimary">
			<div class="card__event box__card-primary">
				<img src="imagenes/Events/Concurso.jpg" alt="">
				<h2>Reconomientos</h2>
				<p>Se les estimula a los niños desde pequeños para que puedan mejorar sus habilidades y así lograr que puedan vencer los distintos desafios que le surjan.</p>
			</div>
			<div class="card__event box__card-primary">
				<img src="imagenes/Events/Fiestas.jpg" alt="">
				<h2>Festividades</h2>
				<p>Se organizan diferentes eventos relacionado a las festividades nacionales para ir inculcando el amor a la patria.</p>
			</div>
			<div class="card__event box__card-primary">
				<img src="imagenes/Events/Simulacro.jpg" alt="">
				<h2>Simulacros</h2>
				<p>Se realiza diferentes eventos de simulacro para que los niños puedan ir mejorando su reacción situaciones en situaciones sísmicas. Eso permitirá que tengan una buena reacción.</p>
			</div>
			</div>
		</div>
	</div>
	<!-- INFORMACIÓN BREVE -->
	<div class="container__about div__offset">
	<div class="about">
			<div class="text__about">
				<h1>PRESENTACIÓN</h1>
				<p>Contamos con unas instalaciones de vanguardia que reflejan nuestra firme apuesta por la modernidad y la eficiencia, creando un entorno ideal para el aprendizaje y el desarrollo de nuestros estudiantes. Nuestro campus ha sido diseñado pensando en brindar un ambiente propicio para la educación de calidad, donde cada espacio se ha planificado meticulosamente.</p>
			</div>	
		<div class="image__about">
			<img src="imagenes/Resources/Fondo.jpg" alt="">
		</div>
	</div>
	</div>
	<!-- SERVICIOS -->
	<div class="container__service container__card-primary div__offset">
		<div class="service card__primary">
			<div class="text__service text__card-primary">
				<p>¿QUÉ BRINDAMOS?</p>
				<h1>SERVICIOS VARIOS</h1>
			</div>
			<div class="container__card-service container__box-cardPrimary">
				<div class="card__service box__card-primary">
					<img src="imagenes/Services/Discussing.png" alt="">
					<h2>TUTORIA PERSONALIZADA</h2>
					<p>Se brinda servicio personalizado para el desarrollo de cada estudiante.</p>
				</div>
				<div class="card__service box__card-primary">
					<img src="imagenes/Services/Teacher.png" alt="">
					<h2>EXPERIENCIA EDUCACIONAL</h2>
					<p>Contamos con los mejores docentes capacitados para brindar una excelente enseñanza.</p>
				</div>
				<div class="card__service box__card-primary">
					<img src="imagenes/Services/Donation.png" alt="">
					<h2>TRABAJO SOCIAL</h2>
					<p>Se realiza diferentes actividades sociales para que los estudiantes puedan poner en práctica los valores que aprenden en la institución.</p>
				</div>
				<div class="card__service box__card-primary">
					<img src="imagenes/Services/Parents.png" alt="">
					<h2>ATENCIÓN AL CLIENTE</h2>
					<p>Se atiende a los padres en los horarios asignados para resolver dudas sobre el aprendizaje del estudiante.</p>
				</div>
				<div class="card__service box__card-primary">
					<img src="imagenes/Services/School.png" alt="">
					<h2>BUENA INFRAESTRUCTURA</h2>
					<p>Tenemos a disposición el ámbiente idóneo para que los alumnos puedan desenvolverse de la mejor manera.</p>
				</div>
				<div class="card__service box__card-primary">
					<img src="imagenes/Services/Travel.png" alt="">
					<h2>VISITAS CULTURALES</h2>
					<p>Se realiza salidas con todo el plantel estudiantil para visitar lugares con riqueza histórica.</p>
				</div>

			</div>
		</div>
	</div>
	<!-- AGENDA CONSULTA -->
	
	<div class="container__agent text__card-primary">
	<form action="https://formsubmit.co/mariamontessori200@gmail.com"  method="POST">
		<h1>AGENDA CONSULTA</h1>
	<div class="input_group">
		<div class="container__input">
			<input type="text" name="name" placeholder="Nombre y Apellido"  required title="Ingrese solo letras en este campo">
			<i class="fa-solid fa-user"></i>
		</div>
		<div class="container__input">
			<input type="text" name="phone" placeholder="904302310" pattern="\d{9}" required title="Ingrese Número de Celular de 9 dígitos">
			<i class="fa-solid fa-phone"></i>
		</div>
		<div class="container__input">
			<input type="email" name="email" placeholder="Correo Electrónico" pattern="[a-zA-Z0-9._%+-]+@gmail.com" required title="Ingrese correctamente su Correo Electrónico">
			<i class="fa-solid fa-envelope"></i>
		</div>
		<div class="container__input">
			<textarea name="message" placeholder="Detalles de la consulta" required></textarea>
			<i class="fa-solid fa-message"></i>
		
		</div>
		<input type="submit" name="send" class="btn__text-agent btn__text" onclick="myFunction()">
	</div>
	</form>

	<div class="map">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3902.124553398594!2d-77.05160562402075!3d-12.034945241682644!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105cf2e942b9201%3A0x550a39908d0bb2b!2sAv.%20Zarumilla%20532%2C%20Lima%2015102!5e0!3m2!1ses-419!2spe!4v1699726160532!5m2!1ses-419!2spe" width="650" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
</div>
</main>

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