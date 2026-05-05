<?php
// public/procesar_login_administrador.php
session_start();
include("../Config/conexionbd.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo_empleado = $_POST['codigo_empleado'];
    $password = $_POST['password'];

    try {
        // 1. Buscar administrador por código de empleado
        $sql = "SELECT id, codigo_empleado, email, password_hash 
                FROM administradores 
                WHERE codigo_empleado = ? 
                LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$codigo_empleado]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Validar credenciales
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Guardar datos en la sesión
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['codigo_empleado'] = $admin['codigo_empleado'];
            $_SESSION['email'] = $admin['email'];

            // Redirigir al panel del administrador
            header("Location: ../public/index_administrador.php");
            exit();
        } else {
            // Código o contraseña incorrectos
            header("Location: ../formularios/iniciar_sesion_administradorF.php?error=credenciales");
            exit();
        }
    } catch (Exception $e) {
        error_log("Error en login administrador: " . $e->getMessage());
        header("Location: ../formularios/iniciar_sesion_administradorF.php?error=sistema");
        exit();
    }
} else {
    header("Location: ../formularios/iniciar_sesion_administradorF.php");
    exit();
}
