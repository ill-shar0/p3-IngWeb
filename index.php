<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Incluir jQuery y jQuery UI para el calendario -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
</head>
<body>
    <div class="container">
        <h1>Formulario de Registro</h1>
        
        <form action="procesar.php" method="POST">
            <!-- Nombre -->
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <!-- Apellido -->
            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" required>
            </div>

            <!-- Edad -->
            <div class="form-group">
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" min="1" max="120" required>
            </div>

            <!-- Sexo -->
            <div class="form-group">
                <label>Sexo:</label>
                <div class="radio-group">
                    <input type="radio" id="masculino" name="sexo" value="Masculino" required>
                    <label for="masculino">Masculino</label>
                    
                    <input type="radio" id="femenino" name="sexo" value="Femenino">
                    <label for="femenino">Femenino</label>
                </div>
            </div>

            <!-- País de Residencia (Dropdown desde BD) -->
            <div class="form-group">
                <label for="pais_residencia">País de Residencia:</label>
                <select id="pais_residencia" name="pais_residencia" required>
                    <option value="">Seleccione un país</option>
                    <?php
                    // Conexión para obtener países
                    $conexion = new mysqli("localhost", "root", "", "formulario_inscripcion");
                    $resultado = $conexion->query("SELECT id, nombre FROM paises ORDER BY nombre");
                    
                    while($fila = $resultado->fetch_assoc()) {
                        echo "<option value='{$fila['id']}'>{$fila['nombre']}</option>";
                    }
                    $conexion->close();
                    ?>
                </select>
            </div>

            <!-- Nacionalidad (Dropdown desde BD) -->
            <div class="form-group">
                <label for="nacionalidad">Nacionalidad:</label>
                <select id="nacionalidad" name="nacionalidad" required>
                    <option value="">Seleccione una nacionalidad</option>
                    <?php
                    // Reutilizamos la misma consulta para nacionalidades
                    $conexion = new mysqli("localhost", "root", "", "formulario_inscripcion");
                    $resultado = $conexion->query("SELECT id, nacionalidad FROM paises ORDER BY nacionalidad");
                    
                    while($fila = $resultado->fetch_assoc()) {
                        echo "<option value='{$fila['id']}'>{$fila['nacionalidad']}</option>";
                    }
                    $conexion->close();
                    ?>
                </select>
            </div>

            <!-- Temas Tecnológicos (Checkboxes desde BD - Orden específico) -->
            <div class="form-group">
                <label>Temas Tecnológicos que le gustaría aprender:</label>
                <div class="checkbox-group">
                    <?php
                    // Conexión para obtener SOLO los temas seleccionados en el orden específico
                    $conexion = new mysqli("localhost", "root", "", "formulario_inscripcion");
                    
                    // Consulta con los IDs específicos en el orden deseado
                    $resultado = $conexion->query("
                        SELECT id, nombre FROM temas 
                        WHERE id IN (1, 3, 5, 9, 2, 7, 11, 12)
                        ORDER BY FIELD(id, 1, 3, 5, 9, 2, 7, 11, 12)
                    ");
                    
                    while($fila = $resultado->fetch_assoc()) {
                        echo "<div class='checkbox-item'>";
                        echo "<input type='checkbox' id='tema_{$fila['id']}' name='temas[]' value='{$fila['id']}'>";
                        echo "<label for='tema_{$fila['id']}'>{$fila['nombre']}</label>";
                        echo "</div>";
                    }
                    
                    $conexion->close();
                    ?>
                </div>
            </div>

            <!-- Correo -->
            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>

            <!-- Celular -->
            <div class="form-group">
                <label for="celular">Celular:</label>
                <input type="tel" id="celular" name="celular" required>
            </div>

            <!-- Fecha del Evento (Calendario) -->
            <div class="form-group">
                <label for="fecha_evento">Fecha del Evento:</label>
                <input type="text" id="fecha_evento" name="fecha_evento" required readonly>
                <small>Haga clic para seleccionar la fecha</small>
            </div>

            <!-- Observaciones -->
            <div class="form-group">
                <label for="observaciones">Observaciones o Consulta sobre el evento:</label>
                <textarea id="observaciones" name="observaciones" rows="4"></textarea>
            </div>

            <!-- Botones al final del formulario -->
            <div class="botones-group">
                <button type="submit" class="btn-submit">Enviar Formulario</button>
                <a href="reporte.php" class="btn-reporte">Ver Registros</a>
            </div>
        </form>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> ITECH. All rights reserved.</p>
        <p>Contacto: info@itech.com | Tel: +507 123-4567</p>
    </footer>

    <script>
        // Configuración del calendario
        $(function() {
            $("#fecha_evento").datepicker({
                dateFormat: 'yy-mm-dd',
                minDate: 0, // No permite fechas pasadas
                changeMonth: true,
                changeYear: true,
                yearRange: '2024:2026',
                showAnim: 'fadeIn'
            });
        });
    </script>
</body>
</html>