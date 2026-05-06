<?php
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$fecha = $_POST['fecha'] ?? null;
$materia = $_POST['materia'] ?? null;

if ($fecha && $materia) {
    try {
        $stmt = $pdo->prepare("DELETE FROM asistencias WHERE fecha = ? AND materia = ?");
        $stmt->execute([$fecha, $materia]);
        if ($stmt->rowCount() > 0) {
            header('Location: modificar_asistencia.php?deleted=1');
        } else {
            header('Location: modificar_asistencia.php?error=1');
        }
        exit;
    } catch (Exception $e) {
        header('Location: modificar_asistencia.php?error=1');
        exit;
    }
} else {
    header('Location: modificar_asistencia.php?error=1');
    exit;
}
?>
