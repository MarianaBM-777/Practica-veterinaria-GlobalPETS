<?php
// public/procesar_registro_veterinario.php
session_start();
include("../Config/conexionbd.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo_veterinario = $_POST['codigo_veterinario'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // 1. Verificar si el código de veterinario existe en la BD
        $sql = "SELECT id, email FROM veterinarios WHERE codigo_veterinario = ? LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$codigo_veterinario]);
        $vet = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$vet) {
            // El código no existe → no se puede registrar
            header("Location: ../public/suscribirse_veterinario.php?error=codigo_invalido");
            exit();
        }

        if (!empty($vet['email'])) {
            // Ya existe un veterinario registrado con ese código
            header("Location: ../public/suscribirse_veterinario.php?error=ya_registrado");
            exit();
        }

        // 2. Insertar el email y la contraseña encriptada
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sqlUpdate = "UPDATE veterinarios SET email = ?, password_hash = ? WHERE codigo_veterinario = ?";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([$email, $password_hash, $codigo_veterinario]);

        // 3. Redirigir al login con mensaje de éxito
        header("Location: ../public/iniciar_sesion_veterinario.php?registro=exitoso");
        exit();
    } catch (Exception $e) {
        error_log("Error en registro veterinario: " . $e->getMessage());
        header("Location: ../public/suscribirse_veterinario.php?error=sistema");
        exit();
    }
} else {
    header("Location: ../public/suscribirse_veterinario.php");
    exit();
}
