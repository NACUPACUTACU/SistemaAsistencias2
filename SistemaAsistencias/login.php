<?php
session_start();
require_once 'includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // En este ejemplo, usamos credenciales hardcodeadas (admin/admin)
    // En un entorno real, deberías usar la base de datos y passwords hasheados
    if ($usuario === 'admin' && $password === 'admin') {
        $_SESSION['usuario'] = $usuario;
        header('Location: menu.php');
        exit;
    } else {
        header('Location: index.php?error=1');
        exit;
    }
}
?>
