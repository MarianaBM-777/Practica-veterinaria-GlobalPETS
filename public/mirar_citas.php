
<?php
session_start();
include("../config/conexionbd.php");

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    header("Location: iniciar_sesion.php?mensaje=Debes iniciar sesión para ver tus citas.");
    exit();
}

$dueno_id = $_SESSION['usuario_id'];

$mensaje = '';
$tipo_mensaje = '';

// === ACCIÓN: Cancelar cita ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancelar'])) {
    $id_cita = (int)$_POST['id_cita'];
    
    $stmt = $pdo->prepare("SELECT dueno_id FROM citas WHERE id = ?");
    $stmt->execute([$id_cita]);
    $cita = $stmt->fetch();
    
    if ($cita && $cita['dueno_id'] == $dueno_id) {
        $pdo->prepare("UPDATE citas SET estado = 'cancelada' WHERE id = ?")->execute([$id_cita]);
        $mensaje = "Cita cancelada correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "No puedes cancelar esta cita.";
        $tipo_mensaje = "error";
    }
    
    header("Location: mirar_citas.php?msg=" . urlencode($mensaje) . "&type=" . $tipo_mensaje);
    exit();
}

// === ACCIÓN: Editar cita (solo fecha y hora) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id_cita = (int)$_POST['id_cita'];
    $nueva_fecha = trim($_POST['fecha']);
    $nueva_hora = trim($_POST['hora']);
    $nuevo_inicio = $nueva_fecha . ' ' . $nueva_hora;
    
    if (empty($nueva_fecha) || empty($nueva_hora)) {
        $mensaje = "Fecha y hora son obligatorias.";
        $tipo_mensaje = "error";
    } elseif (strtotime($nuevo_inicio) < time()) {
        $mensaje = "La fecha y hora deben ser futuras.";
        $tipo_mensaje = "error";
    } else {
        $stmt = $pdo->prepare("SELECT dueno_id, estado FROM citas WHERE id = ?");
        $stmt->execute([$id_cita]);
        $cita = $stmt->fetch();
        
        if ($cita && $cita['dueno_id'] == $dueno_id && in_array($cita['estado'], ['pendiente', 'confirmada'])) {
            $pdo->prepare("UPDATE citas SET inicio = ? WHERE id = ?")
                ->execute([$nuevo_inicio, $id_cita]);
            $mensaje = "Cita actualizada correctamente.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "No puedes editar esta cita.";
            $tipo_mensaje = "error";
        }
    }
    
    header("Location: mirar_citas.php?msg=" . urlencode($mensaje) . "&type=" . $tipo_mensaje);
    exit();
}

// === OBTENER CITAS DEL USUARIO CON DATOS COMPLEMENTARIOS ===
$stmt = $pdo->prepare("
    SELECT 
        c.id,
        c.inicio,
        c.estado,
        m.especie,
        s.nombre AS nombre_servicio
    FROM citas c
    INNER JOIN mascotas m ON c.mascota_id = m.id
    INNER JOIN servicios s ON c.servicio_id = s.id
    WHERE c.dueno_id = ?
    ORDER BY c.inicio ASC
");
$stmt->execute([$dueno_id]);
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensaje desde URL (después de redirección)
if (isset($_GET['msg'])) {
    $mensaje = htmlspecialchars($_GET['msg']);
    $tipo_mensaje = $_GET['type'] ?? 'info';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Citas | GlobalPETS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f8f9fa;
    }
    .header {
      background: linear-gradient(to right, #8bc34a, #219ebc);
      padding: 20px 0;
      color: white;
      text-align: center;
    }
    .table th {
      background-color: #f1f3f5;
    }
    .btn-editar { background-color: #ffc107; border: none; color: #212529; }
    .btn-cancelar { background-color: #dc3545; border: none; color: white; }
    .estado-cancelada { text-decoration: line-through; color: #6c757d; }
  </style>
</head>
<body>

<div class="header">
  <h1><i class="fas fa-calendar-check"></i> Mis Citas</h1>
  <p>Administra tus citas agendadas</p>
</div>

<div class="container mt-4">

  <?php if ($mensaje): ?>
    <div class="alert alert-<?= $tipo_mensaje === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
      <?= $mensaje ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (empty($citas)): ?>
    <div class="text-center py-5">
      <i class="fas fa-calendar-times" style="font-size: 3rem; color: #ccc;"></i>
      <h4 class="mt-3">No tienes citas agendadas</h4>
      <a href="citas.php" class="btn btn-primary mt-2">Agendar una cita</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>Servicio</th>
            <th>Especie</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($citas as $cita): ?>
            <?php
            $datetime = new DateTime($cita['inicio']);
            $fecha = $datetime->format('Y-m-d');
            $hora = $datetime->format('H:i');
            $fecha_mostrar = $datetime->format('d/m/Y');
            $hora_mostrar = $datetime->format('g:i A');
            ?>
            <tr class="<?= $cita['estado'] === 'cancelada' ? 'estado-cancelada' : '' ?>">
              <td><?= htmlspecialchars($cita['nombre_servicio']) ?></td>
              <td><?= ucfirst(htmlspecialchars($cita['especie'])) ?></td>
              <td><?= $fecha_mostrar ?></td>
              <td><?= $hora_mostrar ?></td>
              <td>
                <?php
                $badges = [
                    'pendiente' => '<span class="badge bg-warning text-dark">Pendiente</span>',
                    'confirmada' => '<span class="badge bg-success">Confirmada</span>',
                    'cancelada' => '<span class="badge bg-danger">Cancelada</span>',
                    'completada' => '<span class="badge bg-info text-dark">Completada</span>'
                ];
                echo $badges[$cita['estado']] ?? '<span class="badge bg-secondary">Desconocido</span>';
                ?>
              </td>
              <td>
                <?php if (in_array($cita['estado'], ['pendiente', 'confirmada'])): ?>
                  <!-- Formulario de edición -->
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="id_cita" value="<?= $cita['id'] ?>">
                    <input type="date" name="fecha" value="<?= $fecha ?>" min="<?= date('Y-m-d') ?>" required
                           style="width:120px; font-size:0.85rem; padding:2px;">
                    <input type="time" name="hora" value="<?= $hora ?>" required
                           style="width:90px; font-size:0.85rem; padding:2px;">
                    <button type="submit" name="editar" class="btn btn-editar btn-sm" title="Guardar cambios">
                      <i class="fas fa-save"></i>
                    </button>
                  </form>
                  <!-- Botón cancelar -->
                  <form method="POST" class="d-inline" onsubmit="return confirm('¿Cancelar esta cita? Esta acción no se puede deshacer.');">
                    <input type="hidden" name="id_cita" value="<?= $cita['id'] ?>">
                    <button type="submit" name="cancelar" class="btn btn-cancelar btn-sm" title="Cancelar cita">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                <?php else: ?>
                  <em>Sin acciones</em>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left"></i> Volver al inicio
    </a>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

