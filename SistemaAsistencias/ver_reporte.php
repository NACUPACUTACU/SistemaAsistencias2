<?php
// Generar reporte de asistencia con estadísticas
session_start();
require_once 'includes/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$fecha = $_GET['fecha'] ?? '';
$materia = $_GET['materia'] ?? '';

if (!$fecha) {
    header('Location: generar_reporte.php');
    exit;
}

$materias = [
    'ingenieria' => 'Ingeniería en Software',
    'bases' => 'Base de Datos',
    'simulacion' => 'Simulación',
    'programacion3d' => 'Programación 3D'
];

// Obtener datos de asistencia según filtros
if ($materia && array_key_exists($materia, $materias)) {
    $stmt = $pdo->prepare("
        SELECT a.*, al.nombre 
        FROM asistencias a 
        JOIN alumnos al ON a.alumno_id = al.id 
        WHERE a.fecha = ? AND a.materia = ?
        ORDER BY al.nombre ASC
    ");
    $stmt->execute([$fecha, $materia]);
    $titulo_materia = htmlspecialchars($materias[$materia]);
} else {
    $stmt = $pdo->prepare("
        SELECT a.*, al.nombre 
        FROM asistencias a 
        JOIN alumnos al ON a.alumno_id = al.id 
        WHERE a.fecha = ?
        ORDER BY a.materia, al.nombre ASC
    ");
    $stmt->execute([$fecha]);
    $titulo_materia = 'Todas las Materias';
}

$registros = $stmt->fetchAll();

// Contar estadísticas de asistencia
$total_presentes = 0;
$total_faltas = 0;
$total_justificados = 0;

foreach ($registros as $registro) {
    if ($registro['estado'] == 'presente') $total_presentes++;
    elseif ($registro['estado'] == 'falta') $total_faltas++;
    elseif ($registro['estado'] == 'justificado') $total_justificados++;
}

$total_registros = count($registros);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reporte de Asistencias</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .report-header {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .report-header h2 {
            margin: 0 0 20px 0;
            color: #333;
            text-align: center;
            font-size: 2em;
            background: linear-gradient(to right, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .report-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px;
            border-radius: 10px;
            color: white;
            text-align: center;
        }

        .info-box p {
            margin: 0;
            font-size: 0.9em;
            opacity: 0.9;
        }

        .info-box strong {
            display: block;
            font-size: 1.8em;
            margin-top: 5px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stat-card {
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            color: white;
        }

        .stat-presentes {
            background: linear-gradient(135deg, #28a745, #20c997);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .stat-faltas {
            background: linear-gradient(135deg, #dc3545, #ff6b6b);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .stat-justificados {
            background: linear-gradient(135deg, #ffc107, #ffbe0b);
            color: black;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        .stat-card p {
            margin: 0;
            font-size: 0.9em;
        }

        .stat-card strong {
            display: block;
            font-size: 2em;
            margin-top: 5px;
        }

        .report-table {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .report-table h3 {
            margin-top: 0;
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table thead {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
        }

        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e1e1e1;
        }

        table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .estado-presente {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
            font-weight: 500;
            font-size: 0.9em;
        }

        .estado-falta {
            background: linear-gradient(135deg, #dc3545, #ff6b6b);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
            font-weight: 500;
            font-size: 0.9em;
        }

        .estado-justificado {
            background: linear-gradient(135deg, #ffc107, #ffbe0b);
            color: black;
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-block;
            font-weight: 500;
            font-size: 0.9em;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1em;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }

        button {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-print {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        @media print {
            body {
                background: white;
            }
            .button-group {
                display: none;
            }
            .report-header, .report-table {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>
    <!-- Reporte con estadísticas y tabla de detalles -->
    <div style="width: 90%; max-width: 1200px; margin: 40px auto;">
        <div class="report-header">
            <h2><i class="fas fa-chart-bar"></i> Reporte de Asistencias</h2>
            
            <!-- Información general del reporte -->
            <div class="report-info">
                <div class="info-box">
                    <p>Fecha</p>
                    <strong><?php echo date('d/m/Y', strtotime($fecha)); ?></strong>
                </div>
                <div class="info-box">
                    <p>Materia</p>
                    <strong><?php echo $titulo_materia; ?></strong>
                </div>
                <div class="info-box">
                    <p>Total Registros</p>
                    <strong><?php echo $total_registros; ?></strong>
                </div>
            </div>

            <!-- Tarjetas con conteos de estados -->
            <div class="stats-container">
                <div class="stat-card stat-presentes">
                    <p><i class="fas fa-check-circle"></i> Presentes</p>
                    <strong><?php echo $total_presentes; ?></strong>
                </div>
                <div class="stat-card stat-faltas">
                    <p><i class="fas fa-times-circle"></i> Faltas</p>
                    <strong><?php echo $total_faltas; ?></strong>
                </div>
                <div class="stat-card stat-justificados">
                    <p><i class="fas fa-exclamation-circle"></i> Justificados</p>
                    <strong><?php echo $total_justificados; ?></strong>
                </div>
            </div>
        </div>

        <div class="report-table">
            <!-- Tabla de asistencia o mensaje si no hay datos -->
            <?php if ($total_registros > 0): ?>
                <h3><i class="fas fa-list"></i> Detalle de Asistencias</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nombre del Alumno</th>
                            <th>Materia</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registros as $registro): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($registro['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($materias[$registro['materia']] ?? $registro['materia']); ?></td>
                            <td>
                                <?php 
                                if ($registro['estado'] == 'presente') {
                                    echo '<span class="estado-presente"><i class="fas fa-check"></i> Presente</span>';
                                } elseif ($registro['estado'] == 'falta') {
                                    echo '<span class="estado-falta"><i class="fas fa-times"></i> Falta</span>';
                                } else {
                                    echo '<span class="estado-justificado"><i class="fas fa-exclamation"></i> Justificado</span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-inbox" style="font-size: 3em; color: #ccc; margin-bottom: 15px; display: block;"></i>
                    <p>No hay registros de asistencia para la fecha y materia seleccionadas.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Botones de acción -->
        <div class="button-group">
            <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Imprimir Reporte</button>
            <button class="btn-back" onclick="window.location='generar_reporte.php'"><i class="fas fa-arrow-left"></i> Nueva Búsqueda</button>
            <button class="btn-back" onclick="window.location='menu.php'"><i class="fas fa-home"></i> Volver al Menú</button>
        </div>
    </div>
</body>
</html>
