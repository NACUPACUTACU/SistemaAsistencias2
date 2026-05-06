<?php
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

// Obtener lista de fechas con asistencias registradas
$stmt = $pdo->query("SELECT DISTINCT fecha, materia FROM asistencias ORDER BY fecha DESC");
$registros = $stmt->fetchAll();

$materias = [
    'ingenieria' => 'Ingeniería en Software',
    'bases' => 'Base de Datos',
    'simulacion' => 'Simulación',
    'programacion3d' => 'Programación 3D'
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modificar Asistencias</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="attendance-list">
        <h2>Modificar Asistencias</h2>
<<<<<<< HEAD
        <?php if (isset($_GET['deleted'])): ?>
            <div style="background:#d4edda;color:#155724;padding:10px 20px;border-radius:8px;margin-bottom:20px;">Asistencias eliminadas correctamente.</div>
        <?php elseif (isset($_GET['error'])): ?>
            <div style="background:#f8d7da;color:#721c24;padding:10px 20px;border-radius:8px;margin-bottom:20px;">No se pudo eliminar la asistencia. Verifica la fecha y materia.</div>
        <?php endif; ?>
        

        <?php foreach ($registros as $registro): ?>
        <div class="menu-option" style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
            <div onclick="window.location='editar_asistencia.php?fecha=<?php echo $registro['fecha']; ?>&materia=<?php echo $registro['materia']; ?>'" style="flex:1;cursor:pointer;">
                <h3 style="margin-bottom:0;"><?php echo $materias[$registro['materia']]; ?></h3>
                <p style="margin-top:5px;">Fecha: <?php echo date('d/m/Y', strtotime($registro['fecha'])); ?></p>
            </div>
                <!-- Botón de eliminar eliminado -->
=======
        
        <?php foreach ($registros as $registro): ?>
        <div class="menu-option" onclick="window.location='editar_asistencia.php?fecha=<?php echo $registro['fecha']; ?>&materia=<?php echo $registro['materia']; ?>'">
            <h3><?php echo $materias[$registro['materia']]; ?></h3>
            <p>Fecha: <?php echo date('d/m/Y', strtotime($registro['fecha'])); ?></p>
>>>>>>> 2536241f05124fd1b1c647e5d1aa512228139821
        </div>
        <?php endforeach; ?>

        <button onclick="window.location='menu.php'" class="save-button" style="background: #6c757d;">Volver al Menú</button>
    </div>
</body>
</html>
