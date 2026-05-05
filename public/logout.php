<?php
session_start();

$mensaje = "¡Hasta luego!";

if (isset($_SESSION['nombres']) && isset($_SESSION['apellidos']) && isset($_SESSION['rol_id'])) {
    $nombre_completo = $_SESSION['nombres'] . ' ' . $_SESSION['apellidos'];
    $rol_id = $_SESSION['rol_id'];

    // Determinar tratamiento según el rol
    if ($rol_id == 3) {
        // Cliente
        $mensaje = "¡Hasta luego, Sr./Sra. " . htmlspecialchars($nombre_completo) . "!";
    } elseif ($rol_id == 2) {
        // Veterinario
        $mensaje = "¡Hasta luego, Dr./Dra. " . htmlspecialchars($nombre_completo) . "!";
    } elseif ($rol_id == 1) {
        // Administrador
        $mensaje = "¡Hasta luego, administrador(a) " . htmlspecialchars($nombre_completo) . "!";
    }
}

// Destruir la sesión
session_destroy();

// Redirigir al index con el mensaje
header("Location: index.php?mensaje=" . urlencode($mensaje));
exit();
?>