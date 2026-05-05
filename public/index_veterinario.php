<?php
session_start();

// Si no está logueado, redirigir
if (!isset($_SESSION['vet_id'])) {
    header("Location: iniciar_sesion_veterinario.php?error=no_login");
    exit();
}

include("../Config/conexionbd.php"); 

// Capturamos el contenido del formulario
ob_start();
include("../formularios/index_veterinarioF.php");
$contenido = ob_get_clean();

// Renderizamos la plantilla
include("header_and_footer.php");
