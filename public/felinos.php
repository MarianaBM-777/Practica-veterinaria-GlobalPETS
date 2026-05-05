<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios para Felinos | GlobalPETS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    .header {
      background: linear-gradient(to right, #FFA726, #FB8C00);
      padding: 20px 0;
      color: white;
      text-align: center;
    }

    .service-card {
      border: 1px solid #ddd;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .service-info {
      font-size: 0.9rem;
      color: #666;
    }

    .btn-agendar {
      background: linear-gradient(to right, #32cd32, #00bfff);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: 0.3s;
    }

    .btn-agendar:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .btn-back {
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-back:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .img-fluid {
      border-radius: 8px;
      max-height: 200px;
      object-fit: cover;
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <h1><i class="fas fa-cat"></i> Servicios para Felinos</h1>
    <p>Cuidado profesional para tu gato mimado</p>
  </div>

  <!-- CONTENIDO -->
  <div class="container mt-4">

    <!-- Servicio 1: Cita médico general -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Cita médico general</h4>
          <p>Revisión completa de salud, peso, temperatura, oídos y pelaje. Ideal para chequeos rutinarios o antes de vacunación.</p>
          <div class="service-info">
            <strong>Precio:</strong> $180.000 |
            <strong>Duración:</strong> 25 minutos
          </div>
          <a href="citas.php?especie=felino&servicio=cita_general" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/gato1.png" class="img-fluid" alt="Cita médico general para gatos">
        </div>
      </div>
    </div>

    <!-- Servicio 2: Baño especial para gatos -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Baño especial para gatos</h4>
          <p>Experiencia tranquila y sin estrés. Usamos productos calmantes y secado suave. Incluye corte de uñas y limpieza de oídos.</p>
          <div class="service-info">
            <strong>Precio:</strong> $140.000 |
            <strong>Duración:</strong> 40 minutos
          </div>
          <a href="citas.php?especie=felino&servicio=baño_gato" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/gato2.png" class="img-fluid" alt="Baño especial para gatos">
        </div>
      </div>
    </div>

    <!-- Servicio 3: Spa relajante -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Spa relajante</h4>
          <p>Masaje felino, aromaterapia con lavanda, baño con champú orgánico y sesión de cepillado premium. ¡Tu gato saldrá ronroneando!</p>
          <div class="service-info">
            <strong>Precio:</strong> $220.000 |
            <strong>Duración:</strong> 50 minutos
          </div>
          <a href="citas.php?especie=felino&servicio=spa_gato" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/gato3.jpg" class="img-fluid" alt="Spa relajante para gatos">
        </div>
      </div>
    </div>

    <!-- Botón volver -->
    <div class="text-center mt-4">
      <a href="index.php" class="btn btn-outline-secondary btn-back">
        <i class="fas fa-arrow-left"></i> Volver a inicio
      </a>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>