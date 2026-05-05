<?php
session_start();
include "../Config/conexionbd.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identificador = $_POST['cedula']; // puede ser cédula o email
    $password = $_POST['password'];

    try {
        // Buscar por cedula O email
        $sql = "SELECT id, cedula, nombres, apellidos, email, password_hash, plan_id 
                FROM usuarios 
                WHERE cedula = ? OR email = ? LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$identificador, $identificador]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            // Guardar datos en sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombres'] . ' ' . $usuario['apellidos'];
            $_SESSION['cedula'] = $usuario['cedula'];
            $_SESSION['plan_id'] = $usuario['plan_id'];

            // Determinar nombre del plan
            $nombre_plan = ($usuario['plan_id'] == 2) ? 'PREMIUM' : 'CLÁSICO';

            // Mensaje de bienvenida
            $mensaje = "¡Bienvenid@ al Plan $nombre_plan, " . $_SESSION['usuario_nombre'] . "!";

            // ✅ Redirección especial si venía de citas.php
            if (isset($_SESSION['login_redirect']) && $_SESSION['login_redirect'] === 'citas') {
                unset($_SESSION['login_redirect']); // Limpiar para futuros logins
                header("Location: citas.php?mensaje=" . urlencode($mensaje));
                exit();
            }

            // Por defecto: ir al index
            header("Location: index.php?mensaje=" . urlencode($mensaje));
            exit();

        } else {
            header("Location: iniciar_sesion.php?error=credenciales");
            exit();
        }
    } catch (Exception $e) {
        error_log("Error en login: " . $e->getMessage());
        header("Location: iniciar_sesion.php?error=sistema");
        exit();
    }
} else {
    header("Location: iniciar_sesion.php");
    exit();
}