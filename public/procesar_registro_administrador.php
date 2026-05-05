<?php
// public/procesar_registro_administrador.php
session_start();
include("../Config/conexionbd.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo_empleado = $_POST['codigo_empleado'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // 1. Verificar si el código de empleado existe en la BD
        $sql = "SELECT id, email FROM administradores WHERE codigo_empleado = ? LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$codigo_empleado]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin) {
            // El código no existe → no se puede registrar
            header("Location: ../public/suscribirse_administrador.php?error=codigo_invalido");
            exit();
        }

        if (!empty($admin['email'])) {
            // Ya existe un administrador registrado con ese código
            header("Location: ../public/suscribirse_administrador.php?error=ya_registrado");
            exit();
        }

        // 2. Insertar el email y la contraseña encriptada
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sqlUpdate = "UPDATE administradores SET email = ?, password_hash = ? WHERE codigo_empleado = ?";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([$email, $password_hash, $codigo_empleado]);

        // 3. Redirigir al login con mensaje de éxito
        header("Location: ../public/iniciar_sesion_administrador.php?registro=exitoso");
        exit();
    } catch (Exception $e) {
        error_log("Error en registro administrador: " . $e->getMessage());
        header("Location: ../public/suscribirse_administrador.php?error=sistema");
        exit();
    }
} else {
    header("Location: ../public/suscribirse_administrador.php");
    exit();
}
