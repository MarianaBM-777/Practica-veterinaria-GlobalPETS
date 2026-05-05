<?php

session_start();

function requireLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        //Guardar  la URL solicitada para redirigir después del login
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URL'];
        header("Location: iniciar_sesion.php");
        exit();
    }
}

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}
?>

<?php
session_start();

