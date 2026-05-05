<?php
// formularios/iniciar_sesion_administradorF.php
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
    <h4>ADMINISTRADOR</h4>
  </div>

  <!-- Título -->
  <h4 style="margin-bottom: 20px; color: #333; font-weight: bold; text-align: left;">
    Iniciar Sesión Administrador
  </h4>

  <!-- Formulario -->
  <form action="../public/procesar_login_administrador.php" method="POST" style="text-align: left;">
    <div class="mb-3">
      <label for="codigo_empleado" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Código de Empleado:
      </label>
      <input type="text" id="codigo_empleado" name="codigo_empleado" required
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div class="mb-3" style="margin-top: 15px;">
      <label for="password" style="display:block; margin-bottom:5px; font-size: 0.9rem;">
        Contraseña:
      </label>
      <input type="password" id="password" name="password" required
        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div class="mb-3" style="margin-top: 10px; display: flex; align-items: center; gap: 6px;">
      <input type="checkbox" id="recordar" name="recordar">
      <label for="recordar" style="font-size: 0.85rem;">Recordar mis datos</label>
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

  <!-- Enlaces -->
  <div style="margin-top: 15px; font-size: 0.85rem; text-align: right;">
    <a href="#" style="color: #219ebc; text-decoration: none; margin-right: 10px;">
      ¿Olvidó su contraseña?
    </a>
    <a href="suscribirse_administrador.php" style="color: #219ebc; text-decoration: none;">
      Registrarse
    </a>
  </div>
</div>
