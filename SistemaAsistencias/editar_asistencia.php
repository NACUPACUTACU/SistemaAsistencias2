<?php
// Cargar asistencia de una fecha específica para editar
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$fecha = $_GET['fecha'] ?? '';
$materia = $_GET['materia'] ?? '';

// Validar que fecha y materia no estén vacías
if (!$fecha || !$materia) {
    header('Location: modificar_asistencia.php');
    exit;
}

// Validar que la fecha tenga formato correcto (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    header('Location: modificar_asistencia.php');
    exit;
}

$materias = [
    'ingenieria' => 'Ingeniería en Software',
    'bases' => 'Base de Datos',
    'simulacion' => 'Simulación',
    'programacion3d' => 'Programación 3D'
];

// Obtener asistencias de esa fecha
$stmt = $pdo->prepare("
    SELECT a.*, al.nombre 
    FROM asistencias a 
    JOIN alumnos al ON a.alumno_id = al.id 
    WHERE a.fecha = ? AND a.materia = ?
    ORDER BY al.nombre ASC
");
$stmt->execute([$fecha, $materia]);
$asistencias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Asistencia - <?php echo htmlspecialchars($materias[$materia] ?? 'Materia'); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="attendance-list">
        <h2>Editar Asistencia - <?php echo htmlspecialchars($materias[$materia] ?? 'Materia'); ?></h2>
        <h3>Fecha: <?php echo date('d/m/Y', strtotime($fecha)); ?></h3>
        
        <?php if (count($asistencias) > 0): ?>
        <form action="actualizar_asistencia.php" method="POST">
            <input type="hidden" name="fecha" value="<?php echo htmlspecialchars($fecha); ?>">
            <input type="hidden" name="materia" value="<?php echo htmlspecialchars($materia); ?>">
            
            <?php foreach ($asistencias as $asistencia): ?>
                <div class="attendance-row">
                    <span><?php echo htmlspecialchars($asistencia['nombre']); ?></span>
                    <div class="attendance-options">
                        <label>
                            <input type="radio" name="asistencia[<?php echo (int)$asistencia['alumno_id']; ?>]" 
                                   value="presente" <?php echo $asistencia['estado'] == 'presente' ? 'checked' : ''; ?>>
                            <span class="attendance-option presente">Presente</span>
                        </label>
                        <label>
                            <input type="radio" name="asistencia[<?php echo (int)$asistencia['alumno_id']; ?>]" 
                                   value="falta" <?php echo $asistencia['estado'] == 'falta' ? 'checked' : ''; ?>>
                            <span class="attendance-option falta">Falta</span>
                        </label>
                        <label>
                            <input type="radio" name="asistencia[<?php echo (int)$asistencia['alumno_id']; ?>]" 
                                   value="justificado" <?php echo $asistencia['estado'] == 'justificado' ? 'checked' : ''; ?>>
                            <span class="attendance-option justificado">Justificado</span>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <button type="submit" class="save-button">Guardar Cambios</button>
        </form>
        <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #666;">
            <p style="font-size: 1.1em; margin-bottom: 20px;">No hay registros de asistencia para editar en esta fecha.</p>
            <p style="color: #999; font-size: 0.95em;">Primero debe tomar asistencia para esta materia en esta fecha.</p>
        </div>
        <?php endif; ?>
        
        <button onclick="window.location='modificar_asistencia.php'" class="save-button" style="background: #6c757d;">Volver</button>
    </div>
</body>
</html>
