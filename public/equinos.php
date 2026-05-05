<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios para Equinos | GlobalPETS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    .header {
      background: linear-gradient(to right, #795548, #5D4037);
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
    <h1><i class="fas fa-horse"></i> Servicios para Equinos</h1>
    <p>Cuidado profesional para caballos y ponis</p>
  </div>

  <!-- CONTENIDO -->
  <div class="container mt-4">

    <!-- Servicio 1: Revisión veterinaria -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Revisión veterinaria</h4>
          <p>Examen completo: estado físico, cascos, dentadura, temperatura y comportamiento. Ideal para chequeos rutinarios o antes de competencias.</p>
          <div class="service-info">
            <strong>Precio:</strong> $480.000 |
            <strong>Duración:</strong> 60 minutos
          </div>
          <a href="citas.php?especie=equino&servicio=revision_veterinaria" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/caballo1.jpg" class="service-img" alt="Revisión veterinaria para caballos">
        </div>
      </div>
    </div>

    <!-- Servicio 2: Cuidado de herraduras -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Cuidado de herraduras</h4>
          <p>Limpieza, ajuste y colocación de herraduras por herrador certificado. Incluye evaluación de la pisada y recomendaciones.</p>
          <div class="service-info">
            <strong>Precio:</strong> $320.000 |
            <strong>Duración:</strong> 45 minutos
          </div>
          <a href="citas.php?especie=equino&servicio=herraduras" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/caballo2.png" class="service-img" alt="Cuidado de herraduras">
        </div>
      </div>
    </div>

    <!-- Servicio 3: Baño y cepillado premium -->
    <div class="service-card">
      <div class="row align-items-center">
        <!-- Texto -->
        <div class="col-md-8">
          <h4>Baño y cepillado premium</h4>
          <p>Limpieza profunda con champú especializado, secado al aire y cepillado del pelaje. Incluye aplicación de protector solar para crines.</p>
          <div class="service-info">
            <strong>Precio:</strong> $280.000 |
            <strong>Duración:</strong> 50 minutos
          </div>
          <a href="citas.php?especie=equino&servicio=baño_caballo" class="btn-agendar mt-3">
            <i class="fas fa-calendar-check"></i> Agendar cita
          </a>
        </div>
        <!-- Imagen -->
        <div class="col-md-4 text-center">
          <img src="../assets/img/caballo3.jpg" class="service-img" alt="Baño y cepillado premium">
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