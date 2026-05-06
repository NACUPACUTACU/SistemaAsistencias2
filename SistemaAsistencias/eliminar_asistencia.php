<?php
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$alumno_id = $_POST['alumno_id'] ?? null;
$fecha = $_POST['fecha'] ?? null;
$materia = $_POST['materia'] ?? null;

if ($alumno_id && $fecha && $materia) {
    try {
        $stmt = $pdo->prepare("DELETE FROM asistencias WHERE alumno_id = ? AND fecha = ? AND materia = ?");
        $stmt->execute([$alumno_id, $fecha, $materia]);
        header('Location: editar_asistencia.php?fecha=' . urlencode($fecha) . '&materia=' . urlencode($materia) . '&deleted=1');
        exit;
    } catch (Exception $e) {
        header('Location: editar_asistencia.php?fecha=' . urlencode($fecha) . '&materia=' . urlencode($materia) . '&error=1');
        exit;
    }
} else {
    header('Location: modificar_asistencia.php?error=1');
    exit;
}
?>
