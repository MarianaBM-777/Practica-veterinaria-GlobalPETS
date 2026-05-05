<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GlobalPETS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 10px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        /* Para pantallas pequeñas */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                gap: 15px;
            }
        }

        /* Header */
        header {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 10px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            color: #2e7d32;
            text-decoration: none;
            margin-left: 0;
        }

        .logo img {
            width: 50px;
            height: 50px;
        }

        .search-bar {
            flex-grow: 1;
            max-width: 500px;
            display: flex;
            align-items: center;
            background: #f5f5f5;
            border-radius: 25px;
            padding: 8px 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin: 0 10px;
        }

        .search-bar input {
            flex-grow: 1;
            border: none;
            outline: none;
            padding: 8px 15px;
            font-size: 1rem;
            border-radius: 25px;
        }

        .search-bar button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            color: #333;
        }

        .planes {
            display: flex;
            gap: 15px;
            font-size: 0.9rem;
        }
        .planes-derecha {
           display: flex;
           gap: 15px;
           align-items: center;
           margin-right: 0; /* Alineado a la derecha */
        }

        .plan-item {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.9rem;
            text-decoration: none;
            color: #333;
        }
        .plan-icon {
            width: 20px;
            height: auto;
            vertical-align: middle;
            margin-right: 6px;
        }
        .plan-item:hover {
            text-decoration: underline;
        }

        .plan:hover {
            text-decoration: underline;
        }
        /* menu-desplegable Menu */
        .menu-desplegable {
          position: relative;
          display: inline-block;
          margin-left: 10px;
        }
        .dropdown-toggle {
          display: flex;
          align-items: center;
          gap: 5px;
          cursor: pointer;
          font-size: 0.9rem;
          color: #333;
          transition: 0.3s;
        }
        .dropdown-toggle:hover {
          text-decoration: underline;
        } 
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-width: 150px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
            transform: translateX(-20px); /* Ajusta la posición horizontal */
        }
        .dropdown-menu a {
            display: block;
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
        }
        .dropdown-menu a:hover {
            background: #f0f0f0;
            color: #2e7d32;
        }
        .menu-desplegable:hover .dropdown-menu {
            display: block;
        }
        /* Navigation */
        nav {
            background: white;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a.active {
            color: #2e7d32;
            border-bottom: 2px solid #2e7d32;
        }

        /* Date Banner */
        .date-banner {
            background: linear-gradient(to right, #8bc34a, #219ebc);
            color: white;
            padding: 10px 0;
            text-align: left;
            font-size: 0.9rem;
            margin: 15px 0;
            border-radius: 5px;
        }

        /* Hero Sección */
        .hero {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        @media (min-width: 769px) {
            .hero {
                grid-template-columns: 1fr 1fr;
            }
        }

        .carousel-item {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            border-radius: 8px;
        }

        .hero-right {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            grid-auto-rows: 180px;
            align-content: start;
            margin-left: auto;
            width: 100%;
        }

        @media (min-width: 769px) {
            .hero-right {
                grid-template-columns: repeat(3, 1fr);
                width: 80%;
            }
        }
        .hero-left {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .contenedorp {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 10px;
        }
        
        .banner-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            width: 100%;
        }

        @media (min-width: 769px) {
            .banner-row {
                grid-template-columns: 1fr 1fr;
            }
        }  
        .video-container {
            aspect-ratio: 15/9;
            overflow: hidden;
            border-radius: 8px;
        }
        .ad-vertical {
            aspect-ratio: 15/9;
            overflow: hidden;
            border-radius: 8px;
        }
        .ad-horizontal {
            aspect-ratio: 29/9;
            overflow: hidden;
            border-radius: 8px;
        }

        .pet-category:nth-child(3n+1) { /* Primer elemento de cada fila */
           margin-bottom: 8px; /* Espacio entre filas */
        }

        .pet-category {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            height: 180px;
            transition: transform 0.3s;
        }

        .pet-category:hover {
            transform: scale(1.05);
        }

        .pet-category img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .pet-label {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0);
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 1.5rem;
            text-transform: uppercase;
        }
        .convenio-label{
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0);
            color: black;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 1.5rem;
            text-transform: uppercase;
        }

        /* Botones */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
            justify-content: center;
            align-items: center;
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 50px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: #2e7d32;
            color: white;
        }

        .btn-secondary {
            background: #42a5f5;
            color: white;
        }

        .btn-transport {
            background: #009688;
            color: white;
        }

        .btn i {
            font-size: 1.2rem;
        }

        /* pie de la página */
        footer {
            background: linear-gradient(to right, #2e7d32, #219ebc);
            color: white;
            padding: 20px 0;
            margin-top: 20px;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
        }

        .footer-section h3 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            position: relative;
            padding-left: 25px;
        }

        .footer-section h3::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="white"/></svg>');
            background-size: contain;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section li {
            margin: 8px 0;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-section li i {
            font-size: 0.9rem;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .social-links a {
            color: white;
            text-decoration: none;
        }

        .copyright {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #ccc;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 10px;
        }

        /* Responsive */
        @media (min-width: 720px) {
           .hero-right {
              grid-template-columns: repeat(3, 1fr);
              grid-auto-rows: 180px;
              row-gap: 4px; /* Espacio entre filas reducido */
              column-gap: 8px; /* Espacio entre columnas */
           }
        }
        @media (min-width: 769px) {
           .hero-right {
              grid-template-columns: repeat(3, 1fr);
              grid-auto-rows: 180px;
              row-gap: 4px; /* Espacio entre filas reducido */
              column-gap: 8px; /* Espacio entre columnas */
           }
        }
        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-right {
                grid-template-columns: repeat(2, 1fr);
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 250px;
            }

            .footer-container {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 480px) {
            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-bar {
                width: 100%;
                max-width: none;
            }

            .plans, .user-menu {
                width: 100%;
                text-align: center;
            }

            .pet-category {
                height: 150px;
            }
        }

  </style>
</head>
<body>

    <header>
        <div class="container header-container">
            <!-- Logo -->
            <a href="index.php" class="logo">
                <img src="../assets/img/GlobalPETS_circle_transparent.png" alt="GlobalPETS Logo">
                <span>GlobalPETS</span>
            </a>
            <!-- Barra de búsqueda -->
            <?php include '../includes/barra_busqueda.php'; ?>
           <!-- Planes y acceso a los veterinarios -->
           <div class="planes-derecha">
    <div class="menu-desplegable">
        <div class="dropdown-toggle">
            <img src="../assets/img/plan_premium.jpg" alt="Plan Premium" class="plan-icon"> Plan PREMIUM
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="dropdown-menu">
            <a href="suscribirse.php?plan=premium">Suscribirse</a>
            <a href="iniciar_sesion.php">Iniciar sesión</a>
            <a href="logout.php">Cerrar sesión</a>
        </div>
    </div>

    <div class="menu-desplegable">
        <div class="dropdown-toggle"> 
            <img src="../assets/img/plan_clasico.png" alt="Plan Clásico" class="plan-icon"> Plan CLÁSICO
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="dropdown-menu">
            <a href="suscribirse.php?plan=clasico">Suscribirse</a>
            <a href="iniciar_sesion.php">Iniciar sesión</a>
            <a href="logout.php">Cerrar sesión</a>
        </div>
    </div>

    <div class="menu-desplegable">
        <div class="dropdown-toggle">
            <img src="../assets/img/estetoscopio.jpg" alt="Veterinario" class="plan-icon"> Veterinario
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="dropdown-menu">
            <a href="iniciar_sesion_veterinario.php">iniciar sesion</a>
            <a href="suscribirse_veterinario.php">Registrarse</a>
            <a href="logout.php">Cerrar sesión</a>
        </div>
    </div>
</div>
            
        </div>

    </header>

    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="nav-links">
                <a href="nosotros.php" class="active">Nosotros</a>
                <a href="contactanos.php">Contáctanos</a>
                <a href="iniciar_sesion_administrador.php">Administrador</a>
            </div>
        </div>
    </nav>

   <div style="background: linear-gradient(to right, #8bc34a, #219ebc); color: white; padding: 10px 0; text-align: left; font-size: 0.9rem; margin: 15px 0; border-radius: 5px; width: 100%; max-width: none; box-sizing: border-box;">
      <i class="fas fa-clock"></i> <?php echo date('l, d \d\e F \d\e Y - H:i'); ?>
    </div>

  <!-- Contenido dinámico -->
  <main class="container">
    <?php
      if (isset($contenido)) {
        echo $contenido;
      }
    ?>
  </main>

  <!-- Footer -->
    <footer>
        <div class="container footer-container">
            <div class="footer-section">
                <h3>Convenios</h3>
                <ul>
                    <li><i class="fas fa-folder"></i> Clínica Animal Cali</li>
                    <li><i class="fas fa-folder"></i> Universidad Vet</li>
                    <li><i class="fas fa-folder"></i> Fundación Huellitas</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contacto</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> Tel: +57 300 123 4567</li>
                    <li><i class="fas fa-envelope"></i> Email: info@globalpets.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> Dirección: Calle 12 #34-56, Cali, Colombia</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Síguenos</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                </div>
            </div>
        </div>

        <div class="copyright">
            &copy; 2025 GlobalPETS - Todos los derechos reservados
        </div>
    </footer>


</body>
</html>