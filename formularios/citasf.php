<?php
session_start();
include("../config/conexionbd.php");

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: iniciar_sesion.php");
    exit();
}

$dueno_id = $_SESSION['usuario_id']; // Ya sabemos que está logueado

// Definir servicios por especie (usado tanto en POST como en GET)
$servicios_por_especie = [
    'canino' => [
        ['nombre' => 'Cita médico general', 'valor' => 'general', 'precio' => 200000, 'duracion' => 30],
        ['nombre' => 'Baño y corte', 'valor' => 'especial', 'precio' => 120000, 'duracion' => 45],
        ['nombre' => 'Limpieza premium', 'valor' => 'limpieza', 'precio' => 240000, 'duracion' => 60]
    ],
    'felino' => [
        ['nombre' => 'Cita médico general', 'valor' => 'general', 'precio' => 180000, 'duracion' => 25],
        ['nombre' => 'Baño especial para gatos', 'valor' => 'especial', 'precio' => 140000, 'duracion' => 40],
        ['nombre' => 'Spa relajante', 'valor' => 'limpieza', 'precio' => 220000, 'duracion' => 50]
    ],
    'ave' => [
        ['nombre' => 'Revisión de salud', 'valor' => 'general', 'precio' => 160000, 'duracion' => 20],
        ['nombre' => 'Corte de alas y uñas', 'valor' => 'especial', 'precio' => 100000, 'duracion' => 15],
        ['nombre' => 'Baño y acondicionamiento', 'valor' => 'limpieza', 'precio' => 120000, 'duracion' => 30]
    ],
    'equino' => [
        ['nombre' => 'Revisión veterinaria', 'valor' => 'general', 'precio' => 480000, 'duracion' => 60],
        ['nombre' => 'Cuidado de herraduras', 'valor' => 'especial', 'precio' => 320000, 'duracion' => 45],
        ['nombre' => 'Baño y cepillado premium', 'valor' => 'limpieza', 'precio' => 280000, 'duracion' => 50]
    ],
    'pez' => [
        ['nombre' => 'Revisión de salud de peces', 'valor' => 'general', 'precio' => 140000, 'duracion' => 30],
        ['nombre' => 'Limpieza de acuario', 'valor' => 'especial', 'precio' => 200000, 'duracion' => 45],
        ['nombre' => 'Diseño y mantenimiento premium', 'valor' => 'limpieza', 'precio' => 600000, 'duracion' => 90]
    ]
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validar entradas
    $nombre_propietario = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['tel'] ?? '');
    $tipo_cita = $_POST['tipo_cita'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $hora_inicio = $_POST['hora_inicio'] ?? '';
    $hora_fin = $_POST['hora_fin'] ?? '';
    $notas = $_POST['notas'] ?? '';
    $especie_seleccionada = $_POST['especie_seleccionada'] ?? null;
    $es_nueva_mascota = ($_POST['es_nueva_mascota'] ?? '0') === '1';

    // Validar campos obligatorios (mascota se valida más abajo)
    if (empty($nombre_propietario) || empty($correo) || empty($telefono) || empty($tipo_cita) || empty($fecha) || empty($hora_inicio) || empty($hora_fin)) {
        echo "<script>alert('Por favor complete todos los campos.'); window.history.back();</script>";
        exit;
    }

    // Validar formato de hora
    if (!preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora_inicio) || !preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora_fin)) {
        echo "<script>alert('Formato de hora inválido.'); window.history.back();</script>";
        exit;
    }

    // --- Manejo de mascota ---
    $mascota_id = null;

    if ($es_nueva_mascota) {
        // Registrar nueva mascota
        $nombre_mascota = trim($_POST['nueva_mascota_nombre'] ?? '');
        $especie_mascota = $_POST['nueva_mascota_especie'] ?? '';

        if (empty($nombre_mascota) || empty($especie_mascota)) {
            echo "<script>alert('Nombre y especie de la mascota son obligatorios.'); window.history.back();</script>";
            exit;
        }

        // Validar especie
        $especies_validas = ['canino', 'felino', 'ave', 'equino', 'pez'];
        if (!in_array($especie_mascota, $especies_validas)) {
            echo "<script>alert('Especie de mascota no válida.'); window.history.back();</script>";
            exit;
        }

        // Insertar nueva mascota
        $stmt_mascota = $pdo->prepare("INSERT INTO veterinaria.mascotas (nombre, especie, dueno_id, activo, created_at) VALUES (?, ?, ?, 1, NOW())");
        if (!$stmt_mascota->execute([$nombre_mascota, $especie_mascota, $dueno_id])) {
            echo "<script>alert('Error al registrar la mascota.'); window.history.back();</script>";
            exit;
        }
        $mascota_id = $pdo->lastInsertId();
        $especie_seleccionada = $especie_mascota;
    } else {
        // Usar mascota existente
        $mascota_id = $_POST['mascota_id'] ?? null;
        if (!$mascota_id) {
            echo "<script>alert('Selecciona una mascota.'); window.history.back();</script>";
            exit;
        }

        // Validar que la mascota pertenece al dueño
        $check_mascota = $pdo->prepare("SELECT id, especie FROM veterinaria.mascotas WHERE id = ? AND dueno_id = ? AND activo = 1");
        $check_mascota->execute([$mascota_id, $dueno_id]);
        $mascota_data = $check_mascota->fetch();
        if (!$mascota_data) {
            echo "<script>alert('Mascota no válida.'); window.history.back();</script>";
            exit;
        }
        $especie_seleccionada = $mascota_data['especie'];
    }

    // Validar que la especie sea válida
    if (!$especie_seleccionada || !array_key_exists($especie_seleccionada, $servicios_por_especie)) {
        echo "<script>alert('Especie no válida.'); window.history.back();</script>";
        exit;
    }

    // Determinar servicio_id y precio
    $servicio_id = null;
    $precio_servicio = 50.00; // Precio por defecto

    foreach ($servicios_por_especie[$especie_seleccionada] as $servicio) {
        if ($servicio['valor'] === $tipo_cita) {
            $precio_servicio = $servicio['precio'];
            break;
        }
    }

    // Determinar servicio_id y precio según especie y tipo
$servicio_id = null;
$precio_servicio = 50.00;

// Mapeo de servicios por especie y tipo (usa los IDs reales que obtengas de la BD)
$servicios_mapeo = [
    'canino' => [
        'general' => 4,   // Cita médico general - Canino
        'especial' => 5,  // Baño y corte - Canino  
        'limpieza' => 6   // Limpieza premium - Canino
    ],
    'felino' => [
        'general' => 7,   // Cita médico general - Felino
        'especial' => 8,  // Baño especial para gatos
        'limpieza' => 9   // Spa relajante - Felino
    ],
    'ave' => [
        'general' => 10,  // Revisión de salud - Ave
        'especial' => 11, // Corte de alas y uñas - Ave
        'limpieza' => 12  // Baño y acondicionamiento - Ave
    ],
    'equino' => [
        'general' => 13,  // Revisión veterinaria - Equino
        'especial' => 14, // Cuidado de herraduras - Equino
        'limpieza' => 15  // Baño y cepillado premium - Equino
    ],
    'pez' => [
        'general' => 16,  // Revisión de salud de peces
        'especial' => 17, // Limpieza de acuario
        'limpieza' => 18  // Diseño y mantenimiento premium - Peces
    ]
];

if (isset($servicios_mapeo[$especie_seleccionada][$tipo_cita])) {
    $servicio_id = $servicios_mapeo[$especie_seleccionada][$tipo_cita];
    // Obtener el precio real de la base de datos
    $precio_stmt = $pdo->prepare("SELECT precio FROM veterinaria.servicios WHERE id = ?");
    $precio_stmt->execute([$servicio_id]);
    $precio_row = $precio_stmt->fetch();
    $precio_servicio = $precio_row ? (float)$precio_row['precio'] : 50.00;
} else {
    echo "<script>alert('Servicio no disponible para esta especie.'); window.history.back();</script>";
    exit;
}

    // ✅ Obtener un veterinario válido
    $veterinario_result = $pdo->query("SELECT id FROM veterinaria.veterinarios LIMIT 1");
    $veterinario_row = $veterinario_result->fetch();
    if ($veterinario_row) {
        $veterinario_id = $veterinario_row['id'];
    } else {
        echo "<script>alert('No hay veterinarios disponibles. Por favor, contacte al administrador.'); window.history.back();</script>";
        exit;
    }

    // Fecha y hora completa
    $inicio = $fecha . " " . $hora_inicio;
    $fin = $fecha . " " . $hora_fin;

    // Generar token de confirmación
    $token = bin2hex(random_bytes(32));

    // Insertar en citas
    $stmt = $pdo->prepare("INSERT INTO veterinaria.citas (mascota_id, dueno_id, servicio_id, veterinario_id, inicio, fin, estado, notas, confirmacion_token, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $estado = 'pendiente';
    if (!$stmt->execute([$mascota_id, $dueno_id, $servicio_id, $veterinario_id, $inicio, $fin, $estado, $notas, $token])) {
        echo "<script>
                alert('Error al guardar la cita: " . addslashes(implode(', ', $stmt->errorInfo())) . "');
                window.history.back();
              </script>";
        exit;
    }

    $cita_id = $pdo->lastInsertId();

    // LA VISTA v_citas_detalle SE ACTUALIZARÁ AUTOMÁTICAMENTE
    // No es necesario insertar manualmente en la vista

    echo "<script>
            alert('Cita agendada con éxito. ¡Revisa tu correo para confirmar!');
            window.location.href='index.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GlobalPETS | Agendar Cita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      background: #fff;
      padding: 12px 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      z-index: 100;
    }

    .logo img {
      height: 60px;
      object-fit: contain;
    }

    .search-bar input {
      width: 100%;
      padding: 10px 15px;
      border-radius: 25px;
      border: 1px solid #ddd;
      font-size: 1rem;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .dropdown-toggle {
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: bold;
      border: none;
      background: transparent !important;
      color: #444 !important;
    }

    .cita-container {
      display: flex;
      gap: 30px;
      margin: 40px auto;
      max-width: 1100px;
      flex-wrap: wrap;
    }

    .calendar-box, .form-box {
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .calendar-box {
      flex: 1;
      min-width: 300px;
      background: #fafafa;
    }

    .form-box {
      flex: 2;
      min-width: 300px;
      background: #fff;
    }

    .form-box h4 {
      margin-bottom: 20px;
      font-weight: bold;
      color: #4FC3F7;
    }

    .form-control {
      margin-bottom: 15px;
      border-radius: 10px;
    }

    .options {
      display: flex;
      gap: 15px;
      margin: 20px 0;
      flex-wrap: wrap;
    }

    .option-btn {
      flex: 1;
      min-width: 120px;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
      cursor: pointer;
      font-weight: bold;
      border: 2px solid #ccc;
      transition: 0.3s;
      position: relative;
    }

    .option-btn .service-details {
      font-size: 0.8rem;
      margin-top: 5px;
      opacity: 0.8;
    }

    .option-btn.active, .option-btn:hover {
      border-color: #4FC3F7;
      background: #E3F2FD;
      color: #0277BD;
    }

    .btn-confirm {
      background: linear-gradient(to right, #32cd32, #00bfff);
      color: #fff;
      padding: 14px 30px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: 0.3s;
    }

    .btn-confirm:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    .servicio-info {
      background: #f8f9fa;
      padding: 10px;
      border-radius: 8px;
      margin-top: 15px;
      display: none;
    }

    .servicio-info.show {
      display: block;
    }

    @media (max-width: 768px) {
      .cita-container {
        flex-direction: column;
      }
      .calendar-box, .form-box {
        width: 100%;
      }
      .options {
        flex-direction: column;
      }
      .option-btn {
        width: 100%;
      }
    }
  </style>
</head>

<body>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="cita-container">

    <!-- Calendario Interactivo -->
    <div class="calendar-box">
      <label for="flatpickr-cal" class="form-label fw-bold">Selecciona fecha y hora</label>
      <input type="text" id="flatpickr-cal" class="form-control" placeholder="Selecciona fecha y hora" readonly>
    </div>

    <!-- Formulario -->
    <div class="form-box">
      <h4>Agendar cita disponible</h4>
      <form method="POST" action="">
        <!-- CAMPOS OCULTOS -->
        <input type="hidden" name="fecha" id="fecha_hidden">
        <input type="hidden" name="hora_inicio" id="hora_inicio_hidden">
        <input type="hidden" name="hora_fin" id="hora_fin_hidden">
        <input type="hidden" name="tipo_cita" id="tipo_cita_hidden">
        <input type="hidden" name="especie_seleccionada" id="especie_seleccionada" value="">
        
        <input type="text" name="nombre" class="form-control" placeholder="Nombre del propietario" required>
        <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
        <input type="tel" name="tel" class="form-control" placeholder="Teléfono" required>

        <!-- Selección o registro de mascota -->
        <div class="mb-3">
            <label class="form-label fw-bold">Tu mascota</label>
            <?php
            // Consultar mascotas del dueño
            $mascotas_stmt = $pdo->prepare("SELECT id, nombre, especie FROM veterinaria.mascotas WHERE dueno_id = ? AND activo = 1");
            $mascotas_stmt->execute([$dueno_id]);
            $mascotas = $mascotas_stmt->fetchAll();
            $tiene_mascotas = !empty($mascotas);
            ?>

            <?php if ($tiene_mascotas): ?>
                <!-- Tiene mascotas: mostrar select -->
                <select name="mascota_id" id="mascota_select" class="form-control" required onchange="actualizarServiciosPorMascota(this.value)">
                    <option value="">-- Selecciona una mascota --</option>
                    <?php foreach ($mascotas as $row): ?>
                        <option value="<?= htmlspecialchars($row['id']) ?>" data-especie="<?= htmlspecialchars($row['especie']) ?>"><?= htmlspecialchars($row['nombre']) ?> (<?= htmlspecialchars(ucfirst($row['especie'])) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="nueva_mascota_check" onchange="toggleRegistroMascota(this.checked)">
                    <label class="form-check-label" for="nueva_mascota_check">Registrar una nueva mascota</label>
                </div>
            <?php endif; ?>

            <!-- Formulario para nueva mascota (siempre visible si no tiene mascotas, o al marcar checkbox) -->
            <div id="registro_mascota" class="mt-3 <?= $tiene_mascotas ? 'd-none' : '' ?>">
                <input type="text" name="nueva_mascota_nombre" id="nueva_mascota_nombre" class="form-control mb-2" placeholder="Nombre de la mascota" maxlength="50" <?= $tiene_mascotas ? 'disabled' : '' ?>>
                <select name="nueva_mascota_especie" id="nueva_mascota_especie" class="form-control" <?= $tiene_mascotas ? 'disabled' : '' ?>>
                    <option value="">-- Especie --</option>
                    <option value="canino">Canino</option>
                    <option value="felino">Felino</option>
                    <option value="ave">Ave</option>
                    <option value="equino">Equino</option>
                    <option value="pez">Pez</option>
                </select>
                <input type="hidden" name="es_nueva_mascota" id="es_nueva_mascota" value="<?= $tiene_mascotas ? '0' : '1' ?>">
            </div>

            <?php if (!$tiene_mascotas): ?>
                <input type="hidden" name="es_nueva_mascota" value="1">
            <?php endif; ?>
        </div>

        <!-- Tipo de cita -->
        <p class="fw-bold mt-3">¿Qué desea agendar?</p>
        
        <?php
        // Determinar la especie actual
        $especie_actual = null;
        
        // Si viene por URL (desde las páginas de servicios)
        if (isset($_GET['especie'])) {
            $especie_get = $_GET['especie'];
            if (array_key_exists($especie_get, $servicios_por_especie)) {
                $especie_actual = $especie_get;
            }
        }
        
        // Servicios disponibles para la especie actual
        $servicios_disponibles = $especie_actual ? $servicios_por_especie[$especie_actual] : [];
        ?>

        <?php if ($especie_actual): ?>
            <input type="hidden" name="especie_seleccionada" id="especie_seleccionada" value="<?= htmlspecialchars($especie_actual) ?>">
            
            <div class="options" id="servicios_container">
                <?php foreach ($servicios_disponibles as $index => $servicio): ?>
                    <div class="option-btn" onclick="selectOption(this)" data-value="<?= $servicio['valor'] ?>" data-precio="<?= $servicio['precio'] ?>" data-duracion="<?= $servicio['duracion'] ?>">
                        <?= htmlspecialchars($servicio['nombre']) ?>
                        <div class="service-details">
                            <strong>$<?= number_format($servicio['precio'], 0, ',', '.') ?></strong> | 
                            <?= $servicio['duracion'] ?> min
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div id="servicio-info" class="servicio-info show">
                <div class="info-content">
                    <!-- La información se actualizará con JavaScript -->
                </div>
            </div>
            
        <?php else: ?>
            <div id="servicios_container">
                <div class="alert alert-warning">
                    <i class="fas fa-paw"></i> Selecciona una mascota para ver los servicios disponibles.
                </div>
            </div>
            <div id="servicio-info" class="servicio-info"></div>
        <?php endif; ?>

        <!-- Notas -->
        <div class="mb-3">
          <label for="notas" class="form-label fw-bold">Notas (opcional)</label>
          <textarea name="notas" id="notas" class="form-control" rows="3" placeholder="Ej: La mascota tiene miedo a las inyecciones..."></textarea>
        </div>

        <!-- Botón de confirmar -->
        <button type="submit" class="btn-confirm">
          <i class="fas fa-check"></i> Confirmar cita
        </button>
      </form>
    </div>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Flatpickr JS -->
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

  <script>
    let selectedDate = null;
    let selectedHour = null;

    // Inicializar calendario
    flatpickr("#flatpickr-cal", {
      enableTime: true,
      dateFormat: "Y-m-d H:i",
      time_24hr: true,
      minDate: "today",
      locale: "es",
      minuteIncrement: 30,
      onChange: function(selectedDates, dateStr, instance) {
        if (selectedDates.length > 0) {
          const date = selectedDates[0];
          const year = date.getFullYear();
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const day = String(date.getDate()).padStart(2, '0');
          const hours = String(date.getHours()).padStart(2, '0');
          const minutes = String(date.getMinutes()).padStart(2, '0');

          selectedDate = `${year}-${month}-${day}`;
          selectedHour = `${hours}:${minutes}`;

          // Establecer valores en campos ocultos DENTRO del formulario
          document.getElementById('fecha_hidden').value = selectedDate;
          document.getElementById('hora_inicio_hidden').value = selectedHour;

          // Calcular hora de fin (30 min después)
          const finDate = new Date(date.getTime() + 30 * 60000);
          const finHours = String(finDate.getHours()).padStart(2, '0');
          const finMinutes = String(finDate.getMinutes()).padStart(2, '0');
          document.getElementById('hora_fin_hidden').value = `${finHours}:${finMinutes}`;
        }
      }
    });

    // Servicios por especie (debe coincidir con PHP)
    const serviciosPorEspecie = {
        'canino': [
            {nombre: 'Cita médico general', valor: 'general', precio: 200000, duracion: 30},
            {nombre: 'Baño y corte', valor: 'especial', precio: 120000, duracion: 45},
            {nombre: 'Limpieza premium', valor: 'limpieza', precio: 240000, duracion: 60}
        ],
        'felino': [
            {nombre: 'Cita médico general', valor: 'general', precio: 180000, duracion: 25},
            {nombre: 'Baño especial para gatos', valor: 'especial', precio: 140000, duracion: 40},
            {nombre: 'Spa relajante', valor: 'limpieza', precio: 220000, duracion: 50}
        ],
        'ave': [
            {nombre: 'Revisión de salud', valor: 'general', precio: 160000, duracion: 20},
            {nombre: 'Corte de alas y uñas', valor: 'especial', precio: 100000, duracion: 15},
            {nombre: 'Baño y acondicionamiento', valor: 'limpieza', precio: 120000, duracion: 30}
        ],
        'equino': [
            {nombre: 'Revisión veterinaria', valor: 'general', precio: 480000, duracion: 60},
            {nombre: 'Cuidado de herraduras', valor: 'especial', precio: 320000, duracion: 45},
            {nombre: 'Baño y cepillado premium', valor: 'limpieza', precio: 280000, duracion: 50}
        ],
        'pez': [
            {nombre: 'Revisión de salud de peces', valor: 'general', precio: 140000, duracion: 30},
            {nombre: 'Limpieza de acuario', valor: 'especial', precio: 200000, duracion: 45},
            {nombre: 'Diseño y mantenimiento premium', valor: 'limpieza', precio: 600000, duracion: 90}
        ]
    };

    function generarBotonesServicios(especie) {
        const container = document.getElementById('servicios_container');
        const infoDiv = document.getElementById('servicio-info');
        
        if (!serviciosPorEspecie[especie]) {
            container.innerHTML = '<div class="alert alert-warning"><i class="fas fa-paw"></i> Especie no válida.</div>';
            infoDiv.classList.remove('show');
            return;
        }
        
        let html = '';
        serviciosPorEspecie[especie].forEach(servicio => {
            html += `
                <div class="option-btn" onclick="selectOption(this)" data-value="${servicio.valor}" data-precio="${servicio.precio}" data-duracion="${servicio.duracion}">
                    ${servicio.nombre}
                    <div class="service-details">
                        <strong>$${servicio.precio.toLocaleString('es-CO')}</strong> | 
                        ${servicio.duracion} min
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        infoDiv.classList.add('show');
        document.getElementById('especie_seleccionada').value = especie;
    }

    function actualizarServiciosPorMascota(mascotaId) {
        if (!mascotaId) {
            document.getElementById('servicios_container').innerHTML = '<div class="alert alert-warning"><i class="fas fa-paw"></i> Selecciona una mascota para ver los servicios disponibles.</div>';
            document.getElementById('servicio-info').classList.remove('show');
            document.getElementById('especie_seleccionada').value = '';
            return;
        }
        
        // Obtener la especie de la opción seleccionada
        const select = document.getElementById('mascota_select');
        const selectedOption = select.options[select.selectedIndex];
        const especie = selectedOption.getAttribute('data-especie');
        
        if (especie) {
            generarBotonesServicios(especie);
        }
    }

    function actualizarServiciosPorEspecie(especie) {
        if (especie) {
            generarBotonesServicios(especie);
        } else {
            document.getElementById('servicios_container').innerHTML = '<div class="alert alert-warning"><i class="fas fa-paw"></i> Selecciona una especie para ver los servicios disponibles.</div>';
            document.getElementById('servicio-info').classList.remove('show');
            document.getElementById('especie_seleccionada').value = '';
        }
    }

    function selectOption(el) {
        document.querySelectorAll('.option-btn').forEach(btn => btn.classList.remove('active'));
        el.classList.add('active');
        const value = el.getAttribute('data-value');
        const precio = el.getAttribute('data-precio');
        const duracion = el.getAttribute('data-duracion');
        
        document.getElementById('tipo_cita_hidden').value = value;
        
        // Actualizar información del servicio
        const infoContent = document.querySelector('#servicio-info .info-content');
        if (infoContent) {
            infoContent.innerHTML = `
                <strong>Servicio seleccionado:</strong> ${el.textContent.split('$')[0].trim()}<br>
                <strong>Precio:</strong> $${parseFloat(precio).toLocaleString('es-CO')}<br>
                <strong>Duración:</strong> ${duracion} minutos
            `;
        }
    }

    function toggleRegistroMascota(mostrar) {
        const registroDiv = document.getElementById('registro_mascota');
        const select = document.getElementById('mascota_select');
        const nombreInput = document.getElementById('nueva_mascota_nombre');
        const especieSelect = document.getElementById('nueva_mascota_especie');
        const esNuevaMascotaInput = document.getElementById('es_nueva_mascota');
        
        if (mostrar) {
            registroDiv.classList.remove('d-none');
            select.removeAttribute('required');
            
            // Habilitar campos y marcar como nueva mascota
            if (nombreInput) {
                nombreInput.disabled = false;
                nombreInput.setAttribute('required', 'required');
            }
            if (especieSelect) {
                especieSelect.disabled = false;
                especieSelect.setAttribute('required', 'required');
                // Agregar evento onchange si no existe
                especieSelect.onchange = function() {
                    actualizarServiciosPorEspecie(this.value);
                };
            }
            if (esNuevaMascotaInput) {
                esNuevaMascotaInput.value = '1';
            }
            
            // Limpiar servicios
            document.getElementById('servicios_container').innerHTML = '<div class="alert alert-warning"><i class="fas fa-paw"></i> Selecciona una especie para ver los servicios disponibles.</div>';
            document.getElementById('servicio-info').classList.remove('show');
            document.getElementById('especie_seleccionada').value = '';
        } else {
            registroDiv.classList.add('d-none');
            select.setAttribute('required', 'required');
            
            // Deshabilitar campos y desmarcar como nueva mascota
            if (nombreInput) {
                nombreInput.disabled = true;
                nombreInput.removeAttribute('required');
            }
            if (especieSelect) {
                especieSelect.disabled = true;
                especieSelect.removeAttribute('required');
                especieSelect.onchange = null; // Remover evento
            }
            if (esNuevaMascotaInput) {
                esNuevaMascotaInput.value = '0';
            }
            
            // Restaurar servicios de la mascota seleccionada
            if (select.value) {
                actualizarServiciosPorMascota(select.value);
            }
        }
    }

    // Inicializar formulario según el estado inicial
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const especieUrl = urlParams.get('especie');
        if (especieUrl && serviciosPorEspecie[especieUrl]) {
            generarBotonesServicios(especieUrl);
        }
        
        // Si no hay mascotas, habilitar los campos de nueva mascota
        const tieneMascotas = <?php echo $tiene_mascotas ? 'true' : 'false'; ?>;
        if (!tieneMascotas) {
            const nombreInput = document.getElementById('nueva_mascota_nombre');
            const especieSelect = document.getElementById('nueva_mascota_especie');
            
            if (nombreInput) {
                nombreInput.disabled = false;
                nombreInput.setAttribute('required', 'required');
            }
            if (especieSelect) {
                especieSelect.disabled = false;
                especieSelect.setAttribute('required', 'required');
                especieSelect.onchange = function() {
                    actualizarServiciosPorEspecie(this.value);
                };
            }
        }
    });
  </script>
</body>
</html>