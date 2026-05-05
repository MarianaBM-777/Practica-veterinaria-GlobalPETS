<?php
session_start();
include '../Config/conexionbd.php'; // Ajusta la ruta si tu conexión se llama diferente

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['plan'])) {
    header("Location: suscribirse.php?error=datos");
    exit();
}

try {
    $plan = $_POST['plan'];
    
    // Validar y asignar plan_id
    if ($plan === 'premium') {
        $plan_id = 2;
        $nombre_plan = 'PREMIUM';
    } elseif ($plan === 'clasico') {
        $plan_id = 1;
        $nombre_plan = 'CLÁSICO';
    } else {
        throw new Exception("Plan no válido.");
    }

    // Actualizar el plan del usuario en la base de datos
    $stmt = $pdo->prepare("UPDATE usuarios SET plan_id = ? WHERE id = ?");
    $stmt->execute([$plan_id, $_SESSION['usuario_id']]);

    // Obtener nombre del usuario para el mensaje
    $stmt = $pdo->prepare("SELECT nombres, apellidos FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        $nombre_completo = $usuario['nombres'] . ' ' . $usuario['apellidos'];
        $mensaje = "¡Bienvenid@ al Plan $nombre_plan, $nombre_completo!";
    } else {
        $mensaje = "¡Bienvenid@ al Plan $nombre_plan!";
    }

    // Redirigir a index.php con mensaje de bienvenida
    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit();

} catch (Exception $e) {
    error_log("Error en suscripción: " . $e->getMessage());
    header("Location: suscribirse.php?error=suscripcion");
    exit();
}
?>