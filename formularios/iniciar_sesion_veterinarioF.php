<?php
// formularios/iniciar_sesion_veterinarioF.php
?>
<div class="login-box" style="
  max-width: 400px;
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

  <!-- Mensajes -->
  <?php if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso'): ?>
    <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
      ✅ Cuenta de veterinario creada con éxito. Ya puedes iniciar sesión.
    </div>
  <?php elseif (isset($_GET['error'])): ?>
    <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
      <?php 
        if ($_GET['error'] === 'credenciales') {
          echo "❌ Código de veterinario o contraseña incorrectos.";
        } elseif ($_GET['error'] === 'sistema') {
          echo "⚠️ Error interno. Intenta más tarde.";
        }
      ?>
    </div>
  <?php endif; ?>

  <!-- Título -->
  <h4 style="margin-bottom: 20px; color: #333; font-weight: bold; text-align: left;">
    Iniciar Sesión Veterinario
  </h4>

  <!-- Formulario -->
  <form action="../public/procesar_login_veterinario.php" method="POST" style="text-align: left;">
    <div class="mb-3">
      <label for="codigo_veterinario" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Código de Veterinario:
      </label>
      <input type="text" id="codigo_veterinario" name="codigo_veterinario" required autocomplete="username"
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div class="mb-3" style="margin-top: 15px;">
      <label for="password" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Contraseña:
      </label>
      <input type="password" id="password" name="password" required autocomplete="current-password"
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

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
      Continuar
    </button>
  </form>

  <!-- Enlace a registro -->
  <div style="margin-top: 15px; font-size: 0.85rem; text-align: right;">
    <a href="suscribirse_veterinario.php" style="color: #219ebc; text-decoration: none;">
      Crear cuenta de veterinario
    </a>
  </div>
</div>
