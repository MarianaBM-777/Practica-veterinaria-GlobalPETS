<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios para Aves | GlobalPETS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    .header {
      background: linear-gradient(to right, #81C784, #388E3C);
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

    .service-img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 8px;
  display: block;
}
  </style>
</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <h1><i class="fas fa-dove"></i> Servicios para Aves</h1>
    <p>Atención especializada para tus amigos emplumados</p>
  </div>

  <!-- CONTENIDO -->
  <div class="container mt-4">

    <!-- Servicio 1: Revisión de salud -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Revisión de salud</h4>
          <p>Examen completo: peso, plumaje, picos, patas y comportamiento. Recomendaciones nutricionales y de entorno.</p>
          <div class="service-info">
            <strong>Precio:</strong> $160.000 |
            <strong>Duración:</strong> 20 minutos
          </div>
          <a href="citas.php?especie=ave&servicio=revision_salud" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/ave1.jpg" class="service-img" alt="Revisión de salud para aves">
        </div>
      </div>
    </div>

    <!-- Servicio 2: Corte de alas y uñas -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Corte de alas y uñas</h4>
          <p>Procedimiento seguro y rápido para evitar accidentes en casa. Realizado por especialistas en aves.</p>
          <div class="service-info">
            <strong>Precio:</strong> $100.000 |
            <strong>Duración:</strong> 15 minutos
          </div>
          <a href="citas.php?especie=ave&servicio=corte_alas" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/ave2.jpg" class="service-img" alt="Corte de alas y uñas">
        </div>
      </div>
    </div>

    <!-- Servicio 3: Baño y acondicionamiento -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Baño y acondicionamiento</h4>
          <p>Rociado con agua tibia y productos naturales, seguido de secado suave y cepillado de plumas. Ideal para aves de compañía.</p>
          <div class="service-info">
            <strong>Precio:</strong> $120.000 |
            <strong>Duración:</strong> 30 minutos
          </div>
          <a href="citas.php?especie=ave&servicio=baño_ave" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/ave3.jpg" class="service-img" alt="Baño y acondicionamiento para aves">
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