<?php
// Incluir la clase de conexión
require_once 'conexion.php';

// Validar que se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Función para validar y limpiar datos
    function limpiarDatos($dato) {
        $dato = trim($dato);
        $dato = stripslashes($dato);
        $dato = htmlspecialchars($dato);
        return $dato;
    }

    // Función para capitalizar nombres y apellidos (SOLO primera letra en mayúscula)
    function capitalizarTexto($texto) {
        return ucfirst(strtolower($texto));
    }

    // Validar y limpiar cada campo
    $nombre = capitalizarTexto(limpiarDatos($_POST['nombre']));
    $apellido = capitalizarTexto(limpiarDatos($_POST['apellido']));
    $edad = intval(limpiarDatos($_POST['edad']));
    $sexo = limpiarDatos($_POST['sexo']);
    $pais_residencia = intval(limpiarDatos($_POST['pais_residencia']));
    $nacionalidad = intval(limpiarDatos($_POST['nacionalidad']));
    $correo = limpiarDatos($_POST['correo']);
    $celular = limpiarDatos($_POST['celular']);
    $fecha_evento = limpiarDatos($_POST['fecha_evento']);
    $observaciones = limpiarDatos($_POST['observaciones']);
    
    // Validar temas seleccionados
    $temas_seleccionados = [];
    if (isset($_POST['temas'])) {
        foreach ($_POST['temas'] as $tema_id) {
            $temas_seleccionados[] = intval($tema_id);
        }
    }

    // Validaciones adicionales
    $errores = [];

    // Validar edad
    if ($edad < 1 || $edad > 120) {
        $errores[] = "La edad debe estar entre 1 y 120 años.";
    }

    // Validar correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El formato del correo electrónico no es válido.";
    }

    // Validar que se seleccionó al menos un tema
    if (empty($temas_seleccionados)) {
        $errores[] = "Debe seleccionar al menos un tema tecnológico.";
    }

    // Si hay errores, mostrarlos
    if (!empty($errores)) {
        echo "<div style='background: #ffebee; color: #c62828; padding: 20px; border-radius: 8px; max-width: 800px; margin: 20px auto;'>";
        echo "<h2>Errores encontrados:</h2>";
        echo "<ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='index.php' style='display: inline-block; background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 10px;'>Volver al formulario</a>";
        echo "</div>";
        exit();
    }

    // Si no hay errores, guardar en la base de datos
    try {
        $conexion = new Conexion();
        $pdo = $conexion->getConexion();

        // Insertar en la tabla principal
        $sql = "INSERT INTO inscripciones (nombre, apellido, edad, sexo, pais_residencia_id, nacionalidad_id, correo, celular, fecha_evento, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $apellido, $edad, $sexo, $pais_residencia, $nacionalidad, $correo, $celular, $fecha_evento, $observaciones]);
        
        $inscripcion_id = $pdo->lastInsertId();

        // Insertar los temas seleccionados
        if (!empty($temas_seleccionados)) {
            $sql_temas = "INSERT INTO inscripciones_temas (inscripcion_id, tema_id) VALUES (?, ?)";
            $stmt_temas = $pdo->prepare($sql_temas);
            
            foreach ($temas_seleccionados as $tema_id) {
                $stmt_temas->execute([$inscripcion_id, $tema_id]);
            }
        }

        // Mostrar mensaje de éxito
        echo "<div style='background: #e8f5e8; color: #2e7d32; padding: 30px; border-radius: 8px; max-width: 800px; margin: 20px auto; text-align: center;'>";
        echo "<h2>¡Registro exitoso!</h2>";
        echo "<p>Sus datos han sido guardados correctamente.</p>";
        echo "<p><strong>Nombre:</strong> $nombre $apellido</p>";
        echo "<p><strong>Correo:</strong> $correo</p>";
        echo "<p><strong>Fecha del evento:</strong> $fecha_evento</p>";
        echo "<div style='margin-top: 20px;'>";
        echo "<a href='index.php' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Nuevo registro</a>";
        echo "<a href='reporte.php' style='background: #4caf50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;'>Ver reportes</a>";
        echo "</div>";
        echo "</div>";

    } catch (PDOException $e) {
        echo "<div style='background: #ffebee; color: #c62828; padding: 20px; border-radius: 8px; max-width: 800px; margin: 20px auto;'>";
        echo "<h2>Error al guardar los datos:</h2>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<a href='index.php'>Volver al formulario</a>";
        echo "</div>";
    }

} else {
    // Si se intenta acceder directamente al archivo sin enviar formulario
    header("Location: index.php");
    exit();
}
?>