<?php
include("../Config/conexionbd.php"); 

// Capturamos el contenido del formulario
ob_start();
include("../formularios/suscribirse_administradorF.php");
$contenido = ob_get_clean();

// Renderizamos la plantilla
include("header_and_footer.php");
