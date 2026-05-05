<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios para Caninos | GlobalPETS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    .header {
      background: linear-gradient(to right, #4FC3F7, #0277BD);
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
  height: 200px; /* Altura fija */
  object-fit: cover;
  border-radius: 8px;
  display: block;
}
  </style>
</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <h1><i class="fas fa-paw"></i> Servicios para Caninos</h1>
    <p>Atención especializada para tu mejor amigo</p>
  </div>

  <!-- CONTENIDO -->
  <div class="container mt-4">

    <!-- Servicio 1: Cita médico general -->
<div class="service-card">
  <div class="row align-items-center">
    <!-- Texto -->
    <div class="col-md-8">
      <h4>Cita médico general</h4>
      <p>Revisión completa del estado de salud de tu perro. Incluye examen físico, peso, temperatura y evaluación de comportamiento.</p>
      <div class="service-info">
        <strong>Precio:</strong> $200.000 |
        <strong>Duración:</strong> 30 minutos
      </div>
      <a href="citas.php?especie=canino&servicio=cita_general" class="btn-agendar mt-3">
        <i class="fas fa-calendar-check"></i> Agendar cita
      </a>
    </div>

    <!-- Imagen -->
    <div class="col-md-4 text-center">
      <img src="../assets/img/canino1.jpg" alt="Cita médico general" class="service-img">
    </div>
  </div>
</div>

<!-- Servicio 2: Baño y corte -->
<div class="service-card">
  <div class="row align-items-center">
    <!-- Texto -->
    <div class="col-md-8">
      <h4>Baño y corte</h4>
      <p>Limpieza profunda con productos especiales para perros, seguido de peinado y corte de uñas. Ideal para mantener a tu mascota fresca y saludable.</p>
      <div class="service-info">
        <strong>Precio:</strong> 120.000 |
        <strong>Duración:</strong> 45 minutos
      </div>
      <a href="citas.php?especie=canino&servicio=baño_y_corte" class="btn-agendar mt-3">
        <i class="fas fa-calendar-check"></i> Agendar cita
      </a>
    </div>

    <!-- Imagen -->
    <div class="col-md-4 text-center">
      <img src="../assets/img/canino2.jpg" alt="Cita médico general" class="service-img">
    </div>
  </div>
</div>

<!-- Servicio 3: Limpieza premium  -->
<div class="service-card">
  <div class="row align-items-center">
    <!-- Texto -->
    <div class="col-md-8">
      <h4>Limpieza premium</h4>
      <p>Servicio exclusivo que incluye baño, corte, limpieza de oídos, cepillado dental y aplicación de producto antipulgas. ¡Tu perro quedará como nuevo!</p>
      <div class="service-info">
        <strong>Precio:</strong> $240.000 |
        <strong>Duración:</strong> 60 minutos
      </div>
      <a href="citas.php?especie=canino&servicio=limpieza_premium" class="btn-agendar mt-3">
        <i class="fas fa-calendar-check"></i> Agendar cita
      </a>
    </div>

    <!-- Imagen -->
    <div class="col-md-4 text-center">
      <img src="../assets/img/canino3.jpeg" alt="Cita médico general" class="service-img">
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