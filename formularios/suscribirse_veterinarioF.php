<?php
// formularios/suscribirse_veterinarioF.php
?>
<div class="register-box" style="
  max-width: 450px;
  margin: 40px auto;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  padding: 30px;
  text-align: center;
">

  <!-- Logo -->
  <div style="margin-bottom: 20px;">
    <img src="../assets/img/GlobalPETS_circle_transparent.png" alt="GlobalPETS" style="width: 80px;">
    <h4>VETERINARIO</h4>
  </div>

  <!-- Título -->
  <h4 style="margin-bottom: 20px; color: #333; font-weight: bold; text-align: left;">
    Registro Veterinario
  </h4>

  <!-- Formulario -->
  <form action="../public/procesar_registro_veterinario.php" method="POST" style="text-align: left;">

    <!-- Código de Veterinario -->
    <div class="mb-3">
      <label for="codigo_veterinario" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Código de Veterinario:
      </label>
      <input type="text" id="codigo_veterinario" name="codigo_veterinario" required
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <!-- Email -->
    <div class="mb-3" style="margin-top: 15px;">
      <label for="email" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Correo Electrónico:
      </label>
      <input type="email" id="email" name="email" required
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <!-- Password -->
    <div class="mb-3" style="margin-top: 15px;">
      <label for="password" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Contraseña:
      </label>
      <input type="password" id="password" name="password" required
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <!-- Botón -->
    <button type="submit" style="
      width: 100%;
      background: linear-gradient(to right, #8bc34a, #219ebc);
      color: #fff;
      font-weight: bold;
      padding: 12px;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      margin-top: 15px;
    ">
      Crear cuenta de Veterinario
    </button>
  </form>

  <!-- Enlace volver -->
  <div style="margin-top: 15px; font-size: 0.85rem; text-align: right;">
    <a href="iniciar_sesion_veterinario.php" style="color: #219ebc; text-decoration: none;">
      ¿Ya tienes cuenta? Inicia sesión
    </a>
  </div>
</div>
