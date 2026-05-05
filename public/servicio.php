<?php
$servicio = $_GET['servicio'] ?? 'Servicio';
$especie = $_GET['especie'] ?? 'mascota';
$consulta_original = $_GET['q'] ?? 'tu búsqueda';

// Datos de categorías (igual que en tus archivos)
$categorias = [
    'canino' => ['nombre' => 'Caninos', 'descripcion' => 'Cuidado especializado para perros', 'imagen' => '../assets/img/canino1.jpg'],
    'felino' => ['nombre' => 'Felinos', 'descripcion' => 'Atención veterinaria para gatos', 'imagen' => '../assets/img/gato1.png'],
    'ave' => ['nombre' => 'Aves', 'descripcion' => 'Cuidado para aves de compañía', 'imagen' => '../assets/img/ave1.jpg'],
    'equino' => ['nombre' => 'Equinos y Bovinos', 'descripcion' => 'Servicios para caballos y ganado', 'imagen' => '../assets/img/caballo1.jpg'],
    'pez' => ['nombre' => 'Peces', 'descripcion' => 'Atención para acuarios y peceras', 'imagen' => '../assets/img/pez1.jpg']
];

$datos = $categorias[$especie] ?? $categorias['canino'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($servicio) ?> - GlobalPETS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f5f9f5; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .service-card { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-bottom: 40px; }
        .card-header { background: linear-gradient(to right, #2e7d32, #8bc34a); color: white; padding: 22px 30px; text-align: center; }
        .card-body { padding: 30px; text-align: center; }
        .btn { padding: 12px 24px; border-radius: 50px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; margin: 0 10px; }
        .btn-primary { background: linear-gradient(to right, #32cd32, #00bfff); color: white; }
        .btn-secondary { background: #e0e0e0; color: #333; }
        .category-banner { background: white; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); display: flex; align-items: center; gap: 30px; padding: 30px; }
        .category-image { width: 200px; height: 200px; object-fit: cover; border-radius: 12px; }
        @media (max-width: 768px) {
            .category-banner { flex-direction: column; text-align: center; }
            .category-image { width: 100%; height: 200px; }
            .btn { width: 100%; margin: 10px 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Servicio específico -->
        <div class="service-card">
            <div class="card-header">
                <h1><i class="fas fa-paw"></i> <?= htmlspecialchars($servicio) ?></h1>
            </div>
            <div class="card-body">
                <p>Explora los servicios veterinarios disponibles para <strong><?= htmlspecialchars($consulta_original) ?></strong>.</p>
                <div style="margin-top: 20px;">
                    <a href="citas.php?especie=<?= $especie ?>" class="btn btn-primary">
                        <i class="fas fa-calendar-check"></i> Agendar Cita
                    </a>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Inicio
                    </a>
                </div>
            </div>
        </div>

        <!-- Banner de categoría -->
        <div class="category-banner">
            <img src="<?= $datos['imagen'] ?>" alt="<?= $datos['nombre'] ?>" class="category-image">
            <div>
                <h2><?= $datos['nombre'] ?></h2>
                <p><?= $datos['descripcion'] ?></p>
                <a href="<?= $especie ?>s.php" class="btn btn-primary" style="margin-top: 15px;">
                    <i class="fas fa-list"></i> Ver todos los servicios
                </a>
            </div>
        </div>
    </div>
</body>
</html>