<!-- especie.php -->
<?php
$tipo = $_GET['tipo'] ?? 'canino';
$nombres = [
    'canino' => 'Caninos',
    'felino' => 'Felinos',
    'ave' => 'Aves',
    'equino' => 'Equinos y Bovinos',
    'pez' => 'Peces'
];
$titulo = $nombres[$tipo] ?? 'Servicio';
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($titulo) ?> - GlobalPETS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #2e7d32; }
        .back-link { display: inline-block; margin-top: 20px; color: #2e7d32; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($titulo) ?></h1>
        <p>Explora los servicios veterinarios disponibles para <strong><?= strtolower($titulo) ?></strong>.</p>
        <a href="citas.php?especie=<?= htmlspecialchars($tipo) ?>" class="btn">Agendar Cita</a>
        <a href="index.php" class="back-link">← Volver al Inicio</a>
    </div>
</body>
</html>