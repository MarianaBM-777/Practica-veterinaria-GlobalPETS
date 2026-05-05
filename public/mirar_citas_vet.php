<?php
session_start();
include("../Config/conexionbd.php");

// Verificar sesión del veterinario
if (!isset($_SESSION['veterinario_id']) || empty($_SESSION['veterinario_id'])) {
    header("Location: iniciar_sesion_veterinario.php?mensaje=Debes iniciar sesión para ver tus citas.");
    exit();
}

$veterinario_id = $_SESSION['veterinario_id'];

// === ACCIÓN: Actualizar estado de cita ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cita = (int)$_POST['id_cita'];

    if (isset($_POST['completar'])) {
        $pdo->prepare("UPDATE citas SET estado = 'completada' WHERE id = ? AND veterinario_id = ?")
            ->execute([$id_cita, $veterinario_id]);
        $msg = "Cita marcada como completada.";
    } elseif (isset($_POST['cancelar'])) {
        $pdo->prepare("UPDATE citas SET estado = 'cancelada' WHERE id = ? AND veterinario_id = ?")
            ->execute([$id_cita, $veterinario_id]);
        $msg = "Cita cancelada correctamente.";
    }
    
    header("Location: mirar_citas_vet.php?msg=" . urlencode($msg));
    exit();
}

// === CONSULTAR CITAS DEL VETERINARIO ===
$stmt = $pdo->prepare("
    SELECT 
        c.id,
        c.inicio,
        c.estado,
        m.nombre AS mascota,
        cl.nombres AS cliente,
        cl.telefono,
        s.nombre AS servicio
    FROM citas c
    INNER JOIN mascotas m ON c.mascota_id = m.id
    INNER JOIN clientes cl ON c.dueno_id = cl.id
    INNER JOIN servicios s ON c.servicio_id = s.id
    WHERE c.veterinario_id = ?
    ORDER BY c.inicio ASC
");
$stmt->execute([$veterinario_id]);
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Citas Agendadas - Veterinario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2 class="text-center mb-4"><i class="fas fa-stethoscope"></i> Citas Asignadas</h2>

  <?php if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($msg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php if (empty($citas)): ?>
    <div class="text-center py-5">
      <i class="fas fa-calendar-times" style="font-size: 3rem; color: #ccc;"></i>
      <h4 class="mt-3">No tienes citas asignadas actualmente</h4>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-success">
          <tr>
            <th>Cliente</th>
            <th>Mascota</th>
            <th>Servicio</th>
            <th>Teléfono</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($citas as $cita): 
            $fecha = date('d/m/Y', strtotime($cita['inicio']));
            $hora = date('H:i', strtotime($cita['inicio']));
          ?>
          <tr>
            <td><?= htmlspecialchars($cita['cliente']) ?></td>
            <td><?= htmlspecialchars($cita['mascota']) ?></td>
            <td><?= htmlspecialchars($cita['servicio']) ?></td>
            <td><?= htmlspecialchars($cita['telefono']) ?></td>
            <td><?= $fecha ?></td>
            <td><?= $hora ?></td>
            <td>
              <?php
              $colores = [
                'pendiente' => 'warning',
                'confirmada' => 'info',
                'completada' => 'success',
                'cancelada' => 'danger'
              ];
              echo '<span class="badge bg-' . ($colores[$cita['estado']] ?? 'secondary') . '">' . ucfirst($cita['estado']) . '</span>';
              ?>
            </td>
            <td>
              <?php if ($cita['estado'] === 'confirmada' || $cita['estado'] === 'pendiente'): ?>
                <form method="POST" class="d-inline">
                  <input type="hidden" name="id_cita" value="<?= $cita['id'] ?>">
                  <button type="submit" name="completar" class="btn btn-success btn-sm">
                    <i class="fas fa-check"></i>
                  </button>
                </form>
                <form method="POST" class="d-inline" onsubmit="return confirm('¿Cancelar esta cita?');">
                  <input type="hidden" name="id_cita" value="<?= $cita['id'] ?>">
                  <button type="submit" name="cancelar" class="btn btn-danger btn-sm">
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
    <a href="index_veterinario.php" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left"></i> Volver al panel
    </a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
