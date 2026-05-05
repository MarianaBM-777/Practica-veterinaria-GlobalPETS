<?php
// buscar.php
$query = trim($_GET['q'] ?? '');

if (empty($query)) {
    header("Location: index.php");
    exit();
}

$busqueda = strtolower($query);

// Servicios
$servicios = [
    'spa' => 'Spa relajante',
    'baño' => 'Baño y corte',
    'vacunación' => 'Vacunación',
    'vacuna' => 'Vacunación',
    'cirugía' => 'Cirugía menor',
    'médico' => 'Cita médico general',
    'consulta' => 'Cita médico general',
    'limpieza' => 'Limpieza premium',
    'revisión' => 'Revisión de salud',
    'corte de alas' => 'Corte de alas y uñas',
    'herraduras' => 'Cuidado de herraduras',
    'acuario' => 'Limpieza de acuario'
];

// Especies
$especies = [
    'perro' => 'canino',
    'perra' => 'canino',
    'perrito' => 'canino',
    'perrita' => 'canino',
    'firulais' => 'canino',
    'gato' => 'felino',
    'gata' => 'felino',
    'gatito' => 'felino',
    'gatita' => 'felino',
    'ave' => 'ave',
    'loro' => 'ave',
    'caballo' => 'equino',
    'yegua' => 'equino',
    'vaca' => 'equino',
    'pez' => 'pez',
    'peces' => 'pez'
];

$servicio_detectado = null;
$especie_detectada = null;

// Detectar servicio
foreach ($servicios as $palabra => $nombre) {
    if (strpos($busqueda, $palabra) !== false) {
        $servicio_detectado = $nombre;
        break;
    }
}

// Detectar especie
foreach ($especies as $palabra => $tipo) {
    if (strpos($busqueda, $palabra) !== false) {
        $especie_detectada = $tipo;
        break;
    }
}

if ($servicio_detectado && $especie_detectada) {
    header("Location: servicio.php?servicio=" . urlencode($servicio_detectado) . "&especie=" . $especie_detectada . "&q=" . urlencode($query));
} elseif ($especie_detectada) {
    // Redirigir a la página de la categoría completa
    header("Location: " . $especie_detectada . ".php");
} else {
    header("Location: index.php");
}
exit();
?>