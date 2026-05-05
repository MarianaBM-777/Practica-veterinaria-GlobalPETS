<?php 
session_start();
include("../Config/conexionbd.php");

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: iniciar_sesion.php");
    exit();
}

// Obtener datos del usuario y de resultados médicos de la mascota
$usuario_id = $_SESSION['usuario_id'];
$resultados = [];

try {
    // Consultar historial clínico usando la vista `v_historial_por_dueno`
    $stmt = $pdo->prepare("
        SELECT
            mascota,
            especie,
            fecha_consulta,
            diagnostico,
            tratamiento,
            indicaciones
        FROM v_historial_por_dueno
        WHERE cedula = (
            SELECT cedula FROM usuarios WHERE id = ?
        )
        ORDER BY fecha_consulta DESC
    ");
    $stmt->execute([$usuario_id]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "ERROR al cargar el historial: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - GlobalPETS</title>
    <link rel="icon" href="../assets/img/GlobalPETS_l.png" type="image/png">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        body { 
            background: #f4f6f9; 
            padding: 20px; 
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
        }
        header { 
            text-align: center; 
            margin-bottom: 25px; 
        }
        h1 { 
            color: #2e7d32; 
        }
        .user-info { 
            background: #e8f5e8; 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center; 
        }
        .result-card { 
            background: #f9f9f9; 
            padding: 18px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            border-left: 4px solid #2e7d32; 
        }
        .result-header { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 10px; 
        }
        .mascota-nombre { 
            font-weight: bold; 
            font-size: 1.1rem; 
            color: #1b5e20; 
        }
        .fecha { 
            color: #555; 
            font-size: 0.9rem; 
        }
        .campo { 
            margin-bottom: 8px; 
        }
        .campo strong { 
            color: #333; 
        }
        .no-results { 
            text-align: center; 
            color: #666; 
            padding: 30px; 
        }
        .back-link { 
            display: inline-block; 
            margin-top: 20px; 
            color: #2e7d32; 
            text-decoration: none; 
        }
        .back-link:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📋 Resultados Médicos</h1>
            <p>Tu historial clínico digital, siempre a tu alcance.</p>
        </header>

        <div class="user-info">
            ¡Hola, <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario') ?>! 👋
        </div>

        <?php if (!empty($resultados)): ?>
            <?php foreach ($resultados as $res): // ← ¡CORREGIDO AQUÍ! ?>
                <div class="result-card">
                    <div class="result-header">
                        <span class="mascota-nombre"><?= htmlspecialchars($res['mascota']) ?> (<?= htmlspecialchars($res['especie']) ?>)</span>
                        <span class="fecha">📅 <?= date('d/m/Y H:i', strtotime($res['fecha_consulta'])) ?></span>
                    </div>
                    <?php if (!empty($res['diagnostico'])): ?>
                        <div class="campo">
                            <strong>Diagnóstico:</strong> <?= htmlspecialchars($res['diagnostico']) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($res['tratamiento'])): ?>
                        <div class="campo">
                            <strong>Tratamiento:</strong> <?= htmlspecialchars($res['tratamiento']) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($res['indicaciones'])): ?>
                        <div class="campo">
                            <strong>Indicaciones:</strong> <?= htmlspecialchars($res['indicaciones']) ?>
                        </div>
                    <?php endif; ?>  
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <p>🔍 No se encontraron resultados médicos para tus mascotas.</p>
                <p>¿Ya agendaste tu primera cita?</p>
            </div>
        <?php endif; ?>

        <a href="index.php" class="back-link">← Volver al Inicio</a>
    </div>
</body>
</html>