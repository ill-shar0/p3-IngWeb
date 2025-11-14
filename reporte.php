<?php
require_once 'conexion.php';

try {
    $conexion = new Conexion();
    $pdo = $conexion->getConexion();

    // Consulta para obtener todos los registros con información relacionada
    $sql = "
        SELECT 
            i.*,
            pr.nombre as pais_residencia_nombre,
            n.nacionalidad as nacionalidad_nombre,
            GROUP_CONCAT(t.nombre SEPARATOR ', ') as temas_interes
        FROM inscripciones i
        LEFT JOIN paises pr ON i.pais_residencia_id = pr.id
        LEFT JOIN paises n ON i.nacionalidad_id = n.id
        LEFT JOIN inscripciones_temas it ON i.id = it.inscripcion_id
        LEFT JOIN temas t ON it.tema_id = t.id
        GROUP BY i.id
        ORDER BY i.fecha_registro DESC
    ";

    $stmt = $pdo->query($sql);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al obtener los datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inscripciones</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .reporte-container {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .acciones {
            text-align: center;
            margin: 20px 0;
        }
        .total {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="reporte-container">
        <h1>Reporte de Inscripciones</h1>
        
        <div class="total">
            Total de registros: <?php echo count($registros); ?>
        </div>

        <?php if (count($registros) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>País Residencia</th>
                        <th>Nacionalidad</th>
                        <th>Correo</th>
                        <th>Celular</th>
                        <th>Fecha Evento</th>
                        <th>Temas de Interés</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $registro): ?>
                    <tr>
                        <td><?php echo $registro['id']; ?></td>
                        <td><?php echo $registro['nombre'] . ' ' . $registro['apellido']; ?></td>
                        <td><?php echo $registro['edad']; ?></td>
                        <td><?php echo $registro['sexo']; ?></td>
                        <td><?php echo $registro['pais_residencia_nombre']; ?></td>
                        <td><?php echo $registro['nacionalidad_nombre']; ?></td>
                        <td><?php echo $registro['correo']; ?></td>
                        <td><?php echo $registro['celular']; ?></td>
                        <td><?php echo $registro['fecha_evento']; ?></td>
                        <td><?php echo $registro['temas_interes']; ?></td>
                        <td><?php echo $registro['fecha_registro']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; padding: 20px; background: #ffebee; border-radius: 8px;">
                No hay registros disponibles.
            </p>
        <?php endif; ?>

        <div class="acciones">
            <a href="index.php" style="background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;">
                Nuevo registro
            </a>
            <a href="#" onclick="window.print()" style="background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;">
                Imprimir reporte
            </a>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> ITECH. All rights reserved.</p>
        <p>Contacto: info@itech.com | Tel: +507 123-4567</p>
    </footer>
</body>
</html>