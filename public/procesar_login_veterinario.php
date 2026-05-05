<?php
// public/procesar_login_veterinario.php
session_start();
include("../Config/conexionbd.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo_veterinario = $_POST['codigo_veterinario'];
    $password = $_POST['password'];

    try {
        // 1. Buscar veterinario por código
        $sql = "SELECT id, codigo_veterinario, email, password_hash 
                FROM veterinarios 
                WHERE codigo_veterinario = ? 
                LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$codigo_veterinario]);
        $vet = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($vet && password_verify($password, $vet['password_hash'])) {
            // 2. Guardar sesión
            $_SESSION['vet_id'] = $vet['id'];
            $_SESSION['codigo_veterinario'] = $vet['codigo_veterinario'];
            $_SESSION['email'] = $vet['email'];

            // 3. Redirigir al dashboard de veterinario
            header("Location: ../public/index_veterinario.php");
            exit();
        } else {
            header("Location: ../public/iniciar_sesion_veterinario.php?error=credenciales");
            exit();
        }
    } catch (Exception $e) {
        error_log("Error en login veterinario: " . $e->getMessage());
        header("Location: ../public/iniciar_sesion_veterinario.php?error=sistema");
        exit();
    }
} else {
    header("Location: ../public/iniciar_sesion_veterinario.php");
    exit();
}
