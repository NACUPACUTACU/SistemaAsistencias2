<?php
// Formulario para seleccionar fecha y materia del reporte
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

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
    <title>Generar Reportes</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .report-container {
            width: 90%;
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
        }

        .report-container h2 {
            text-align: center;
            color: #333;
            font-size: 2em;
            margin-bottom: 30px;
            background: linear-gradient(to right, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
            outline: none;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .button-group button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .button-group button.primary {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
        }

        .button-group button.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .button-group button.secondary {
            background: #6c757d;
            color: white;
        }

        .button-group button.secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .info-message {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            color: #333;
            font-size: 0.95em;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <h2><i class="fas fa-chart-bar"></i> Generar Reportes</h2>
        
        <div class="info-message">
            <i class="fas fa-info-circle"></i> Selecciona la fecha y materia para ver el reporte de asistencias de ese día.
        </div>

        <!-- Formulario para seleccionar fecha y materia -->
        <form action="ver_reporte.php" method="GET">
            <div class="form-group">
                <label for="fecha">Seleccionar Fecha:</label>
                <input type="date" id="fecha" name="fecha" required>
            </div>

            <div class="form-group">
                <label for="materia">Materia (Opcional):</label>
                <select id="materia" name="materia">
                    <option value="">-- Todas las Materias --</option>
                    <?php foreach ($materias as $key => $valor): ?>
                    <option value="<?php echo $key; ?>"><?php echo htmlspecialchars($valor); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="primary"><i class="fas fa-search"></i> Ver Reporte</button>
                <button type="button" class="secondary" onclick="window.location='menu.php'"><i class="fas fa-arrow-left"></i> Volver</button>
            </div>
        </form>
    </div>
</body>
</html>
