<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicie sesión (Admin)</title>
    <link rel="stylesheet" href="css/login.css">
    <!-- <style>
        /* Estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-image: url(imagenes/Resources/Fondo.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: #333;
        }
        header {
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .container__header {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            width: 60px;
            height: 60px;
            margin-right: 15px;
            border-radius: 50%;
        }

        .logo p {
            font-weight: bold;
            color: #2c3e50;
            font-size: 18px;
        }

        .menu {
            display: flex;
            align-items: center;
        }

        .navbar ul {
            display: flex;
            list-style: none;
        }

        .navbar li {
            margin-right: 20px;
        }

        .navbar a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar a:hover {
            color: #3498db;
        }

        .SocialMedia {
            display: flex;
            margin-left: 20px;
        }

        .SocialMedia a {
            margin-right: 10px;
        }

        .SocialMedia img {
            width: 25px;
            height: 25px;
            transition: transform 0.3s;
        }

        .SocialMedia img:hover {
            transform: scale(1.1);
        }

        main {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 120px);
            padding: 40px 20px;
        }

        .container_form {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
        }

        .input_group {
            margin-bottom: 20px;
        }

        .input_group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .input_group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .input_group input:focus {
            border-color: #3498db;
            outline: none;
        }

        .container_button {
            margin-top: 25px;
            text-align: center;
        }

        .btn__text-form {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn__text-form:hover {
            background-color: #2980b9;
        }

        .link-admin {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .link-admin:hover {
            text-decoration: underline;
        }

        /* Media Queries para Responsive Design */
        
        /* Tablets */
        @media (max-width: 992px) {
            .container__header {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                margin-bottom: 15px;
                justify-content: center;
            }
            
            .menu {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .navbar {
                margin-bottom: 10px;
            }
            
            .SocialMedia {
                margin-left: 0;
            }
        }
        
        /* Dispositivos móviles grandes */
        @media (max-width: 768px) {
            .logo p {
                font-size: 16px;
            }
            
            .navbar ul {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .navbar li {
                margin: 5px 10px;
            }
            
            .container_form {
                padding: 30px 25px;
            }
        }
        
        /* Dispositivos móviles pequeños */
        @media (max-width: 576px) {
            .container__header {
                padding: 0 15px;
            }
            
            .logo {
                flex-direction: column;
            }
            
            .logo img {
                margin-right: 0;
                margin-bottom: 10px;
            }
            
            .logo p {
                font-size: 14px;
                text-align: center;
            }
            
            .menu {
                flex-direction: column;
            }
            
            .navbar {
                margin-bottom: 15px;
            }
            
            .navbar ul {
                flex-direction: column;
                align-items: center;
            }
            
            .navbar li {
                margin: 5px 0;
            }
            
            .SocialMedia {
                justify-content: center;
            }
            
            .container_form {
                padding: 25px 20px;
            }
            
            .input_group input {
                padding: 10px 12px;
                font-size: 14px;
            }
            
            .btn__text-form {
                padding: 10px 25px;
                font-size: 14px;
            }
        }
        
        /* Dispositivos muy pequeños */
        @media (max-width: 380px) {
            .logo p {
                font-size: 13px;
            }
            
            .container_form {
                padding: 20px 15px;
            }
        }
    </style> -->
</head>

<body>
    <header>
        <div class="container__header">
            <div class="logo">
                <a href="index.php">
                    <img src="imagenes/School/logo_M.jpg" alt="Logo I.E.P María Montessori">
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

                <div class="SocialMedia">
                    <a href="https://www.facebook.com/IE80003AAC">
                        <img src="imagenes/Social Media/facebook.png" alt="Facebook">
                    </a>
                    <a href="https://www.instagram.com/andres_avelinocaceres/">
                        <img src="imagenes/Social Media/instagram.png" alt="Instagram">
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container_form">
            <form action="validarAdmin.php" method="POST">
                <div class="input_group">
                    <label>Usuario:</label>
                    <input type="text" name="usuario" placeholder="Ingrese su usuario de administrador">
                </div>
                <div class="input_group">
                    <label>Contraseña:</label>
                    <input type="password" name="password" placeholder="Ingrese su contraseña">
                </div>
                <div class="container_button">
                    <button type="submit" name="send" class="btn__text-form btn__text">Entrar</button>
                </div>
                <div class="input_group">
                    <a href="login.php" class="link-admin">
                        Ingresar como Apoderado
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>