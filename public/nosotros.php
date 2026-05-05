<?php
// Opcional: si necesitas datos dinámicos, incluye conexión aquí
// include '../Config/conexionbd.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - GlobalPETS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset y base */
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

        /* Contenedor general */
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 10px;
        }

        /* Header */
        header {
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            color: #2e7d32;
            text-decoration: none;
        }
        .logo img {
            width: 50px;
            height: 50px;
        }

        /* Navegación */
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
        }
        .nav-links a.active {
            color: #2e7d32;
            border-bottom: 2px solid #2e7d32;
        }

        /* Contenido principal */
        .main-content {
            padding: 40px 0;
        }
        .section-title {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 30px;
            font-size: 2.2rem;
        }
        .about-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }
        .about-text {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .about-text h2 {
            color: #009688;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        .about-text p {
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #2e7d32;
        }
        .card h3 {
            color: #1b5e20;
            margin-bottom: 10px;
        }

        /* Footer */
        footer {
            background: linear-gradient(to right, #2e7d32, #219ebc);
            color: white;
            padding: 20px 0;
            margin-top: 40px;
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
        .copyright {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #ccc;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 10px;
        }

        /* Responsive */
        @media (min-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr 1fr;
            }
            .mission-vision {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="container">
            <a href="index.php" class="logo">
                <img src="../assets/img/GlobalPETS_circle_transparent.png" alt="GlobalPETS Logo">
                <span>GlobalPETS</span>
            </a>
        </div>
    </header>

    <!-- Navegación -->
    <nav>
        <div class="container">
            <div class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="nosotros.php" class="active">Nosotros</a>
                <a href="#">Contáctanos</a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container main-content">
        <h1 class="section-title">Sobre Nosotros</h1>

        <div class="about-grid">
            <div class="about-text">
                <h2>GlobalPETS: El bienestar y cuidado animal es nuestra prioridad</h2>
                <p>
                    Somos una plataforma digital innovadora dedicada a optimizar la gestión de citas veterinarias, 
                    el registro de mascotas y el acceso al historial clínico. Nuestro objetivo es brindar una 
                    experiencia moderna, segura y eficiente tanto para dueños de mascotas como para profesionales 
                    veterinarios.
                </p>
                <p>
                    En GlobalPETS, creemos que el cuidado responsable de las mascotas comienza con una atención 
                    organizada, transparente y accesible. Por eso, desarrollamos una solución integral que 
                    centraliza la información y facilita la comunicación entre todos los actores del ecosistema 
                    veterinario.
                </p>

                <div class="mission-vision">
                    <div class="card">
                        <h3>misión</h3>
                        <p>Brindar una plataforma digital que facilite la gestión de citas, servicios y el historial clínico, garantizando eficiencia y confianza en la atención veterinaria.</p>
                    </div>
                    <div class="card">
                        <h3>visión</h3>
                        <p>Ser la plataforma líder en soluciones digitales para la gestión veterinaria, reconocida por su innovación y aporte al cuidado integral de las mascotas.</p>
                    </div>
                </div>
            </div>

            <div class="about-text">
                <h2>¿Por qué elegirnos?</h2>
                <ul style="padding-left: 20px; margin: 15px 0;">
                    <li>✅ Historial clínico digital seguro y accesible</li>
                    <li>✅ Agenda de citas en línea con recordatorios automáticos</li>
                    <li>✅ Catálogo claro de servicios y precios</li>
                    <li>✅ Notificaciones en tiempo real</li>
                    <li>✅ Compatible con múltiples especies: caninos, felinos, aves, equinos, peces y más</li>
                </ul>
                <p>
                    Nuestro equipo multidisciplinario —formado por analistas, diseñadores, programadores y testers— 
                    trabaja con pasión para ofrecer una herramienta confiable, intuitiva y alineada con las 
                    necesidades reales de clínicas veterinarias y sus clientes.
                </p>
            </div>
        </div>
    </div>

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
                    <li><i class="fas fa-map-marker-alt"></i> Calle 12 #34-56, Cali, Colombia</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Síguenos</h3>
                <div class="social-links" style="display: flex; gap: 15px; margin-top: 10px;">
                    <a href="#" style="color: white; text-decoration: none;"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#" style="color: white; text-decoration: none;"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#" style="color: white; text-decoration: none;"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                </div>
            </div>
        </div>

        <div class="copyright">
            &copy; 2025 GlobalPETS - Todos los derechos reservados
        </div>
    </footer>

</body>
</html>