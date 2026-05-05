<?php
session_start();
include '../Config/conexionbd.php';

if ($_POST) {
    // Recoger datos del formulario
    $cedula = $_POST['cedula'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $plan = $_POST['plan'] ?? 'clasico';

    // Asignar plan_id
    $plan_id = ($plan === 'premium') ? 2 : 1;

    // Insertar usuario (rol_id = 3 → cliente)
    $stmt = $pdo->prepare("
        INSERT INTO usuarios (rol_id, cedula, nombres, apellidos, email, telefono, direccion, password_hash, estado, consent_datos, plan_id)
        VALUES (3, ?, ?, ?, ?, ?, ?, ?, 'activo', 1, ?)
    ");
    $stmt->execute([$cedula, $nombres, $apellidos, $email, $telefono, $direccion, $password, $plan_id]);

    // Obtener el ID del usuario recién creado
    $usuario_id = $pdo->lastInsertId();

    // Iniciar sesión automáticamente
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['usuario_nombre'] = $nombres . ' ' . $apellidos;
    $_SESSION['rol_id'] = 3;

    // Mensaje de bienvenida
    $nombre_plan = ($plan_id == 2) ? 'PREMIUM' : 'CLÁSICO';
    $mensaje = "¡Bienvenid@ al Plan $nombre_plan, " . $_SESSION['usuario_nombre'] . "!";

    // Redirigir al index con mensaje
    header("Location: index.php?mensaje=" . urlencode($mensaje));
    exit();
}
?>