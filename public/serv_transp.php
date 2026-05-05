<?php
session_start();
include '../Config/conexionbd.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: iniciar_sesion.php");
    exit();
}

// Obtener dirección del usuario
$direccion_usuario = "Dirección no registrada";
if (isset($_SESSION['direccion'])) {
    $direccion_usuario = $_SESSION['direccion'];
} else {
    // Intentar obtener de la BD
    $stmt = $pdo->prepare("SELECT direccion FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $user = $stmt->fetch();
    if ($user && !empty($user['direccion'])) {
        $direccion_usuario = $user['direccion'];
        $_SESSION['direccion'] = $direccion_usuario;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transporte de Mascotas - GlobalPETS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; color: #333; line-height: 1.6; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        header { background: white; padding: 15px; text-align: center; margin-bottom: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #009688; margin-bottom: 10px; }
        .info-user { background: #e8f5e8; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .transport-card { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); display: flex; gap: 20px; }
        .transport-logo { width: 80px; height: 80px; background: #e0f7fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #009688; }
        .transport-info { flex: 1; }
        .transport-info h3 { color: #00796b; margin-bottom: 8px; }
        .transport-info p { margin-bottom: 10px; color: #555; }
        .price { font-weight: bold; color: #2e7d32; font-size: 1.2rem; margin: 10px 0; }
        .btn-solicitar { background: #009688; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-solicitar:hover { background: #00796b; transform: translateY(-2px); }
        .back-link { display: inline-block; margin-top: 20px; color: #2e7d32; text-decoration: none; font-weight: bold; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>🚑 Servicio de Transporte</h1>
        <p>Transporte seguro y confiable para tu mascota</p>
    </header>

    <div class="info-user">
        <p><strong>Dirección de recogida:</strong> <?= htmlspecialchars($direccion_usuario) ?></p>
        <p><strong>Destino:</strong> Clínica GlobalPETS, Calle 12 #34-56, Cali</p>
    </div>

    <!-- Zoo Taxi -->
    <div class="transport-card">
        <div class="transport-logo">
            <i class="fas fa-taxi"></i>
        </div>
        <div class="transport-info">
            <h3>Zoo Taxi</h3>
            <p>Servicio puerta a puerta en Cali y ciudades principales. Vehículos climatizados y personal certificado.</p>
            <div class="price">Desde $25.000 COP</div>
            <form action="procesar_transporte.php" method="POST" style="display: inline;">
                <input type="hidden" name="empresa" value="Zoo Taxi">
                <input type="hidden" name="precio" value="25000">
                <button type="submit" class="btn-solicitar">Solicitar Transporte</button>
            </form>
        </div>
    </div>

    <!-- Colombian Pet Shipping -->
    <div class="transport-card">
        <div class="transport-logo">
            <i class="fas fa-plane"></i>
        </div>
        <div class="transport-info">
            <h3>Colombian Pet Shipping</h3>
            <p>Transporte nacional e internacional con protocolos veterinarios y seguimiento en tiempo real.</p>
            <div class="price">Desde $80.000 COP</div>
            <form action="procesar_transporte.php" method="POST" style="display: inline;">
                <input type="hidden" name="empresa" value="Colombian Pet Shipping">
                <input type="hidden" name="precio" value="80000">
                <button type="submit" class="btn-solicitar">Solicitar Transporte</button>
            </form>
        </div>
    </div>

    <!-- Trans Animal Cargo -->
    <div class="transport-card">
        <div class="transport-logo">
            <i class="fas fa-truck"></i>
        </div>
        <div class="transport-info">
            <h3>Trans Animal Cargo</h3>
            <p>Especializado en transporte seguro, climatizado y con monitoreo continuo.</p>
            <div class="price">Desde $35.000 COP</div>
            <form action="procesar_transporte.php" method="POST" style="display: inline;">
                <input type="hidden" name="empresa" value="Trans Animal Cargo">
                <input type="hidden" name="precio" value="35000">
                <button type="submit" class="btn-solicitar">Solicitar Transporte</button>
            </form>
        </div>
    </div>

    <!-- Santamaría Trasteos -->
    <div class="transport-card">
        <div class="transport-logo">
            <i class="fas fa-box"></i>
        </div>
        <div class="transport-info">
            <h3>Santamaría Trasteos</h3>
            <p>Incluye jaulas homologadas y personal capacitado para el manejo de mascotas.</p>
            <div class="price">Desde $30.000 COP</div>
            <form action="procesar_transporte.php" method="POST" style="display: inline;">
                <input type="hidden" name="empresa" value="Santamaría Trasteos">
                <input type="hidden" name="precio" value="30000">
                <button type="submit" class="btn-solicitar">Solicitar Transporte</button>
            </form>
        </div>
    </div>

    <a href="index.php" class="back-link">← Volver al Inicio</a>
</div>

</body>
</html>