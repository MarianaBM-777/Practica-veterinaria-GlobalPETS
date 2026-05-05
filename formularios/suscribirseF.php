<?php 
include "../config/conexionbd.php"; 
$plan = $_GET['plan'] ?? 'clasico'; // Por defecto CLÁSICO
?>



<div class="form-box" style="max-width: 500px; margin: 40px auto; padding: 20px; border-radius: 10px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">

  <style>
    .form-box .form-control,
    .form-box .form-select {
      width: 100%;
      padding: 10px;
      border: 2px solid #00BCD4;
      border-radius: 60px;
      box-sizing: border-box;
      margin-bottom: 0.2px;
    }

    .form-box .form-control:focus,
    .form-box .form-select:focus {
      border-color: #4CAF50;
      outline: none;
    }

    /* Centrar logo y título */
    .form-box .header-form {
      text-align: center;
      margin-bottom: 10px;
    }

    .form-box .header-form img {
      display: block;
      margin: 0 auto 10px auto;
      width: 100px;
    }

    .form-box .header-form h4 {
      font-weight: bold;
      color: #2196F3;
    }

    /* Centrar el botón */
    .form-box .btn-confirm {
      display: block;
      margin: 20px auto 0 auto;
      width: 100%;
    }

      .form-box .btn-confirm {
    display: block;
    width: 80%;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 25px; /* Bordes redondeados */
    background: linear-gradient(to right, #4CAF50, #00BCD4); /* Degradado verde-azul */
    color: white;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
  }

  .form-box .btn-confirm:hover {
    background: linear-gradient(to right, #43A047, #0097A7); /* Degradado más oscuro en hover */
    transform: scale(1.02); /* Pequeño zoom */
  }

  </style>

  <!-- Logo y título centrados -->
  <div class="header-form">
    <img src="../assets/img/GlobalPETS_circle_transparent.png" alt="Logo" />
    <h4>Suscribirse</h4>
  </div>

  <!-- CONTENIDO SUSCRIPCIÓN -->
<main class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-18 col-lg-16">
      <!-- Tarjeta con sombra y borde -->
      <div class="card shadow-sm p-3" style="border-radius: 12px; background: #fff;  width: 100%;">
        <h4 class="mb-4 text-primary">Crear una cuenta</h4>

  <form action="procesar_registro.php" method="POST">
    <!-- ... campos existentes (cedula, nombres, etc.) ... -->

    <div class="mb-3">
      <div class="mb-3">
      <label for="cedula" class="form-label">Cédula</label>
      <input type="text" class="form-control" id="cedula" name="cedula" required />
    </div>

    <div class="mb-3">
      <label for="nombres" class="form-label">Nombres</label>
      <input type="text" class="form-control" id="nombres" name="nombres" required />
    </div>

    <div class="mb-3">
      <label for="apellidos" class="form-label">Apellidos</label>
      <input type="text" class="form-control" id="apellidos" name="apellidos" required />
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Correo electrónico</label>
      <input type="email" class="form-control" id="email" name="email" required />
    </div>

    <div class="mb-3">
      <label for="telefono" class="form-label">Teléfono</label>
      <input type="tel" class="form-control" id="telefono" name="telefono" required />
    </div>

    <div class="mb-3">
      <label for="direccion" class="form-label">Dirección</label>
      <input type="text" class="form-control" id="direccion" name="direccion" required />
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Contraseña</label>
      <input type="password" class="form-control" id="password" name="password" required />
    </div>
      
    <input type="hidden" name="plan" value="<?= htmlspecialchars($plan) ?>">

          <button type="submit" class="btn btn-primary w-100">Suscribirse</button>
        </form>
      </div>
    </div>
  </div>
</main>

<script>
function selectPlan(plan, event) {
    // Remover clase 'active' de todos
    document.querySelectorAll('.option-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    // Añadir clase 'active' al seleccionado
    event.currentTarget.classList.add('active');
    // Guardar valor en input oculto
    document.getElementById('plan').value = plan;
}
</script>
</div>
