<?php
session_start();
require_once 'includes/conexion.php';
<<<<<<< HEAD
date_default_timezone_set('America/Mexico_City'); // Zona horaria correcta para México
=======
>>>>>>> 2536241f05124fd1b1c647e5d1aa512228139821

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$materia = $_GET['materia'] ?? '';
$materias = [
    'ingenieria' => 'Ingeniería en Software',
    'bases' => 'Base de Datos',
    'simulacion' => 'Simulación',
    'programacion3d' => 'Programación 3D'
];

if (!array_key_exists($materia, $materias)) {
    header('Location: menu.php');
    exit;
}

// Obtener la lista de alumnos de la base de datos
$stmt = $pdo->prepare("SELECT * FROM alumnos WHERE materia = ?");
$stmt->execute([$materia]);
$alumnos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tomar Asistencia - <?php echo htmlspecialchars($materias[$materia]); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="attendance-list">
        <h2>Tomar Asistencia - <?php echo htmlspecialchars($materias[$materia]); ?></h2>
        <form action="guardar_asistencia.php" method="POST">
            <input type="hidden" name="materia" value="<?php echo htmlspecialchars($materia); ?>">
<<<<<<< HEAD
            <div class="form-group">
                <label for="fecha">Fecha de la asistencia:</label>
                <input type="date" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
=======
>>>>>>> 2536241f05124fd1b1c647e5d1aa512228139821
            <?php foreach ($alumnos as $alumno): ?>
            <div class="attendance-row">
                <span><?php echo htmlspecialchars($alumno['nombre']); ?></span>
                <div class="attendance-options">
                    <label>
                        <input type="radio" name="asistencia[<?php echo $alumno['id']; ?>]" value="presente" checked>
                        <span class="attendance-option presente">Presente</span>
                    </label>
                    <label>
                        <input type="radio" name="asistencia[<?php echo $alumno['id']; ?>]" value="falta">
                        <span class="attendance-option falta">Falta</span>
                    </label>
                    <label>
                        <input type="radio" name="asistencia[<?php echo $alumno['id']; ?>]" value="justificado">
                        <span class="attendance-option justificado">Justificado</span>
                    </label>
                </div>
            </div>
            <?php endforeach; ?>
            <button type="submit" class="save-button">Guardar Asistencia</button>
        </form>
        <button onclick="window.location='menu.php'" class="save-button" style="background: #6c757d;">Volver al Menú</button>
    </div>
</body>
</html>
