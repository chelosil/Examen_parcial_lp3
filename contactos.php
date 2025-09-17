<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos - Examen Parcial LP3</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .message {
            margin-top: 20px;
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
        }
        .error-input {
            border: 1px solid #f00;
        }
        .error-message {
            color: #f00;
            font-size: 0.85em;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-title">Mi Sitio Web</h1>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.html" class="nav-link">Inicio</a>
                </li>
                <li class="nav-item">
                    <a href="#contactos" class="nav-link active">Contactos</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sección Contactos -->
    <section id="contactos" class="contact-section">
        <div class="container">
            <h2>Formulario de Contacto</h2>
            
            <!-- Formulario para INSERTAR -->
            <form action="procesar.php" method="POST" class="contact-form" id="contactForm">
                <div class="form-group">
                    <label for="nombre">Nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" required>
                    <div id="nombreError" class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" required>
                    <div id="telefonoError" class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="mensaje">Mensaje:</label>
                    <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
                    <div id="mensajeError" class="error-message"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="Insertar" value="1" class="submit-button">Insertar Contacto</button>
                </div>
            </form>

            <hr>

            <!-- Mostrar contactos -->
            <h2>Lista de Contactos</h2>
            <?php
            include 'conexion.php';
            $query = mysqli_query($conexion, "SELECT * FROM contactos ORDER BY fecha DESC");
            
            if (mysqli_num_rows($query) > 0) {
                echo '<table>';
                echo '<tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Mensaje</th><th>Fecha</th><th>Acciones</th></tr>';
                
                while ($resultado = mysqli_fetch_assoc($query)) {
                    $id = $resultado['id'];
                    $nombre = htmlspecialchars($resultado['nombre']);
                    $telefono = htmlspecialchars($resultado['telefono']);
                    $mensaje = htmlspecialchars($resultado['mensaje']);
                    $fecha = $resultado['fecha'];
                    
                    echo "<tr>
                        <td>$id</td>
                        <td>$nombre</td>
                        <td>$telefono</td>
                        <td>" . substr($mensaje, 0, 50) . '...</td>
                        <td>' . date('d/m/Y H:i', strtotime($fecha)) . "</td>
                        <td>
                            <button onclick=\"mostrarFormularioEdicion($id, '$nombre', '$telefono', '" . addslashes($mensaje) . "')\">Editar</button>
                            <form action='procesar.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='id' value='$id'>
                                <button type='submit' name='EnviarBorrar' value='1' onclick=\"return confirm('¿Estás seguro de eliminar este contacto?')\">Eliminar</button>
                            </form>
                        </td>
                    </tr>";
                }
                echo '</table>';
            } else {
                echo '<p>No hay contactos registrados. Agrega uno usando el formulario superior.</p>';
            }
            mysqli_close($conexion);
            ?>

            <!-- Formulario de Edición (oculto inicialmente) -->
            <div id="formularioEdicion" style="display: none; margin-top: 30px; padding: 20px; border: 1px solid #ccc;">
                <h3>Editar Contacto</h3>
                <form action="procesar.php" method="POST" id="editForm">
                    <input type="hidden" name="id" id="editId">
                    
                    <div class="form-group">
                        <label for="editNombre">Nombre:</label>
                        <input type="text" id="editNombre" name="nombre" required>
                        <div id="editNombreError" class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="editTelefono">Teléfono:</label>
                        <input type="text" id="editTelefono" name="telefono" required>
                        <div id="editTelefonoError" class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="editMensaje">Mensaje:</label>
                        <textarea id="editMensaje" name="mensaje" rows="5" required></textarea>
                        <div id="editMensajeError" class="error-message"></div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="EnviarEditar" value="1">Guardar Cambios</button>
                        <button type="button" onclick="ocultarFormularioEdicion()">Cancelar</button>
                    </div>
                </form>
            </div>

            <!-- Mostrar mensajes -->
            <?php
            if (isset($_GET['message'])) {
                echo '<div class="message">' . htmlspecialchars($_GET['message']) . '</div>';
            }
            ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p><strong>Desarrollador:</strong> Marcelo Silvero</p>
            <p><strong>Contacto:</strong> +595 981 234 567</p>
            <p><strong>Red Social:</strong> <a href="https://github.com/chelosil/Examen_parcial_lp3" target="_blank">GitHub</a></p>
        </div>
    </footer>

    <script>
        // Función para validar nombre (solo letras y espacios)
        function validarNombre(nombre) {
            const regex = /^[A-Za-záéíóúÁÉÍÓÚñÑ\s]+$/;
            return regex.test(nombre);
        }

        // Función para validar teléfono (solo números)
        function validarTelefono(telefono) {
            const regex = /^[0-9]+$/;
            return regex.test(telefono);
        }

        // Función para validar mensaje (no vacío)
        function validarMensaje(mensaje) {
            return mensaje.trim() !== '';
        }

        // Función para mostrar error en un campo
        function mostrarError(campoId, mensajeId, mensaje) {
            document.getElementById(campoId).classList.add('error-input');
            document.getElementById(mensajeId).textContent = mensaje;
        }

        // Función para limpiar error de un campo
        function limpiarError(campoId, mensajeId) {
            document.getElementById(campoId).classList.remove('error-input');
            document.getElementById(mensajeId).textContent = '';
        }

        // Validar formulario de inserción
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            let esValido = true;
            const nombre = document.getElementById('nombre').value;
            const telefono = document.getElementById('telefono').value;
            const mensaje = document.getElementById('mensaje').value;

            // Limpiar errores previos
            limpiarError('nombre', 'nombreError');
            limpiarError('telefono', 'telefonoError');
            limpiarError('mensaje', 'mensajeError');

            // Validar nombre
            if (!validarNombre(nombre)) {
                mostrarError('nombre', 'nombreError', 'El nombre solo puede contener letras y espacios.');
                esValido = false;
            }

            // Validar teléfono
            if (!validarTelefono(telefono)) {
                mostrarError('telefono', 'telefonoError', 'El teléfono solo puede contener números.');
                esValido = false;
            }

            // Validar mensaje
            if (!validarMensaje(mensaje)) {
                mostrarError('mensaje', 'mensajeError', 'El mensaje no puede estar vacío.');
                esValido = false;
            }

            // Si no es válido, prevenir el envío del formulario
            if (!esValido) {
                e.preventDefault();
            }
        });

        // Validar formulario de edición
        document.getElementById('editForm').addEventListener('submit', function(e) {
            let esValido = true;
            const nombre = document.getElementById('editNombre').value;
            const telefono = document.getElementById('editTelefono').value;
            const mensaje = document.getElementById('editMensaje').value;

            // Limpiar errores previos
            limpiarError('editNombre', 'editNombreError');
            limpiarError('editTelefono', 'editTelefonoError');
            limpiarError('editMensaje', 'editMensajeError');

            // Validar nombre
            if (!validarNombre(nombre)) {
                mostrarError('editNombre', 'editNombreError', 'El nombre solo puede contener letras y espacios.');
                esValido = false;
            }

            // Validar teléfono
            if (!validarTelefono(telefono)) {
                mostrarError('editTelefono', 'editTelefonoError', 'El teléfono solo puede contener números.');
                esValido = false;
            }

            // Validar mensaje
            if (!validarMensaje(mensaje)) {
                mostrarError('editMensaje', 'editMensajeError', 'El mensaje no puede estar vacío.');
                esValido = false;
            }

            // Si no es válido, prevenir el envío del formulario
            if (!esValido) {
                e.preventDefault();
            }
        });

        // Función para mostrar formulario de edición
        function mostrarFormularioEdicion(id, nombre, telefono, mensaje) {
            document.getElementById('editId').value = id;
            document.getElementById('editNombre').value = nombre;
            document.getElementById('editTelefono').value = telefono;
            document.getElementById('editMensaje').value = mensaje;
            document.getElementById('formularioEdicion').style.display = 'block';
            
            // Scroll al formulario de edición
            document.getElementById('formularioEdicion').scrollIntoView({ behavior: 'smooth' });
        }

        // Función para ocultar formulario de edición
        function ocultarFormularioEdicion() {
            document.getElementById('formularioEdicion').style.display = 'none';
        }

        // Event listeners para limpiar errores al escribir
        document.getElementById('nombre').addEventListener('input', function() {
            limpiarError('nombre', 'nombreError');
        });

        document.getElementById('telefono').addEventListener('input', function() {
            limpiarError('telefono', 'telefonoError');
        });

        document.getElementById('mensaje').addEventListener('input', function() {
            limpiarError('mensaje', 'mensajeError');
        });

        document.getElementById('editNombre').addEventListener('input', function() {
            limpiarError('editNombre', 'editNombreError');
        });

        document.getElementById('editTelefono').addEventListener('input', function() {
            limpiarError('editTelefono', 'editTelefonoError');
        });

        document.getElementById('editMensaje').addEventListener('input', function() {
            limpiarError('editMensaje', 'editMensajeError');
        });
    </script>
</body>
</html>