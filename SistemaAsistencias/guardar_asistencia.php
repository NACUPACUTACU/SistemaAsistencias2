<?php
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

<<<<<<< HEAD

$materia = $_POST['materia'];
$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : date('Y-m-d');
=======
$materia = $_POST['materia'];
$fecha = date('Y-m-d');
>>>>>>> 2536241f05124fd1b1c647e5d1aa512228139821
$asistencias = $_POST['asistencia'];

try {
    $pdo->beginTransaction();

    foreach ($asistencias as $alumno_id => $estado) {
        $stmt = $pdo->prepare("INSERT INTO asistencias (alumno_id, fecha, estado, materia) VALUES (?, ?, ?, ?)");
        $stmt->execute([$alumno_id, $fecha, $estado, $materia]);
    }

    $pdo->commit();
    header('Location: menu.php?success=1');
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: tomar_asistencia.php?materia=' . urlencode($materia) . '&error=1');
}
?>
