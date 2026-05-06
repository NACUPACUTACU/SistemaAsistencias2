<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Asistencias - Menú Principal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .menu-container h2 {
            text-align: center;
            color: #333;
            font-size: 2em;
            margin-bottom: 30px;
            background: linear-gradient(to right, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .menu-option i {
            font-size: 2em;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .user-info {
            text-align: right;
            margin-bottom: 20px;
            color: white;
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <div class="user-info">
            <i class="fas fa-user"></i> Usuario: <?php echo htmlspecialchars($_SESSION['usuario']); ?>
        </div>
        <h2><i class="fas fa-graduation-cap"></i> Sistema de Control de Asistencias</h2>
        <div class="menu-options">
            <div class="menu-option" onclick="window.location='tomar_asistencia.php?materia=ingenieria'">
                <i class="fas fa-laptop-code"></i>
                <h3>Ingeniería en Software</h3>
                <p>Tomar asistencia</p>
            </div>
            <div class="menu-option" onclick="window.location='tomar_asistencia.php?materia=bases'">
                <i class="fas fa-database"></i>
                <h3>Base de Datos</h3>
                <p>Tomar asistencia</p>
            </div>
            <div class="menu-option" onclick="window.location='tomar_asistencia.php?materia=simulacion'">
                <i class="fas fa-project-diagram"></i>
                <h3>Simulación</h3>
                <p>Tomar asistencia</p>
            </div>
            <div class="menu-option" onclick="window.location='tomar_asistencia.php?materia=programacion3d'">
                <i class="fas fa-cube"></i>
                <h3>Programación 3D</h3>
                <p>Tomar asistencia</p>
            </div>
            <div class="menu-option" onclick="window.location='modificar_asistencia.php'">
                <i class="fas fa-edit"></i>
                <h3>Modificar Asistencias</h3>
                <p>Ver y modificar asistencias anteriores</p>
            </div>
                <div class="menu-option" onclick="window.location='generar_reporte.php'">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Crear Reporte</h3>
                    <p>Ver y generar reportes de asistencias</p>
                </div>
            <div class="menu-option" onclick="window.location='cerrar_sesion.php'">
                <i class="fas fa-sign-out-alt"></i>
                <h3>Cerrar Sesión</h3>
                <p>Salir del sistema</p>
            </div>
        </div>
    </div>
</body>
</html>
