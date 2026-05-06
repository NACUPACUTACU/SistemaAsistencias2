<?php
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$fecha = $_POST['fecha'];
$materia = $_POST['materia'];
$asistencias = $_POST['asistencia'];

try {
    $pdo->beginTransaction();

    foreach ($asistencias as $alumno_id => $estado) {
        $stmt = $pdo->prepare("UPDATE asistencias SET estado = ? WHERE alumno_id = ? AND fecha = ? AND materia = ?");
        $stmt->execute([$estado, $alumno_id, $fecha, $materia]);
    }

    $pdo->commit();
    header('Location: modificar_asistencia.php?success=1');
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: editar_asistencia.php?fecha=' . urlencode($fecha) . '&materia=' . urlencode($materia) . '&error=1');
}
?>
