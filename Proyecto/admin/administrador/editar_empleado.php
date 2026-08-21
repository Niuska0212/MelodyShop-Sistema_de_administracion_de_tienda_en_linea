<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}
// Verificar si se ha enviado el ID del empleado a editar
if(isset($_GET["id_empleado"])) {
    $id_empleado = $_GET["id_empleado"];
    // Consultar los datos del empleado seleccionado
    $sql = "SELECT * FROM empleados WHERE id = ?";
    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("i", $id_empleado);
        // Ejecutar la sentencia
        $stmt->execute();
        // Obtener el resultado de la consulta
        $result = $stmt->get_result();
        // Verificar si se obtuvieron resultados
        if($result->num_rows > 0) {
            // Obtener los datos del empleado
            $empleado = $result->fetch_assoc();
            
            // Mostrar el formulario para editar los datos del empleado
            ?>
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <script src="../jquery-3.3.1.min.js"></script>
                <title>Editar Empleado</title>
                <?php include '../sesion.php'; ?>
                <style>
        /* Estilos CSS */
                body {
                    margin: 0;
                    padding: 0;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 120vh;
                    background-image: linear-gradient(to bottom right, #007bff, #ff69b4);
                    font-family: Arial, sans-serif;
                }
                .formulario-container {
                    width: 350px;
                    background-color: white;
                    border-radius: 10px;
                    padding: 20px;
                    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                    margin: auto;
                    margin-top: 50px;
                }

                .formulario-container h2 {
                    text-align: center;
                    margin-bottom: 20px;
                    color: #007bff;
                }

                .formulario-container label {
                    display: block;
                    margin-bottom: 5px;
                    color: #333;
                }

                .formulario-container input[type="text"],
                .formulario-container input[type="email"],
                .formulario-container input[type="password"],
                .formulario-container select {
                    width: 90%;
                    padding: 10px;
                    margin-bottom: 20px;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    text-decoration: none;
                }

                .error-message {
                    color: red;
                    margin-top: 5px;
                    font-size: 0.8em;
                    text-align: center;
                }


                .boton-editar,
                .boton-cancelar {
                    width: 90%;
                    background-color: #007bff;
                    color: white;
                    border: none;
                    padding: 10px;
                    border-radius: 5px;
                    cursor: pointer;
                    transition: background-color 0.3s;
                    text-align: center;
                    text-decoration: none;
                    display: block;
                    margin-bottom: 10px; /* Agregar margen inferior */
                }

                .boton-editar:hover,
                .boton-cancelar:hover {
                    background-color: #0056b3;
                }
            </style>
            </head>
            <body>
            <div class="formulario-container">
                <h2>Editar Empleado</h2>
                <!-- Div para mostrar mensajes de error -->
                <div id="error-message" class="error-message"></div>
                <form id="editarEmpleadoForm" action="guardar_edicion.php" method="POST" onsubmit="return validarFormulario()" enctype="multipart/form-data">
                    <input type="hidden" name="id_empleado" value="<?php echo $empleado['id']; ?>">
                    <label for="nombre">Nombre:</label>
                    <input type="text" name="nombre" value="<?php echo $empleado['nombre']; ?>">
                    <label for="apellidos">Apellidos:</label>
                    <input type="text" name="apellidos" value="<?php echo $empleado['apellidos']; ?>">
                    <label for="correo">Correo:</label>
                    <?php
                    // Campo oculto para almacenar el correo original del empleado
                    echo "<input type='hidden' name='correo_original' value='{$empleado['correo']}'>";
                    // Campo oculto para almacenar el estado de repetición del correo
                    echo "<input type='hidden' name='correo_repetido' id='correo_repetido'>";
                    // Campo de correo electrónico
                    echo "<input type='email' name='correo' id='correo' value='{$empleado['correo']}' onchange='validarCorreo()'>";
                    ?>
                    <span id="correoInfo"></span>
                    <label for="pass">Contraseña:</label>
                    <input type="password" name="pass" id="pass">
                    <label for="rol">Rol:</label>
                    <select name="rol">
                        <option value="1" <?php if($empleado['rol'] == 1) echo "selected"; ?>>Gerente</option>
                        <option value="2" <?php if($empleado['rol'] == 2) echo "selected"; ?>>Ejecutivo</option>
                    </select>
                    <label for="foto">Foto de perfil:</label>
                    <input type="file" name="foto" id="foto">


                    <input type="submit" value="Guardar Cambios" class='boton-editar'>
                    <!-- Botón para cancelar la edición -->
                    <button type="button" onclick="cancelarEdicion()" class='boton-cancelar'>Cancelar</button>
                </form>
            </div>

            <script>
                // Función para enviar los datos del formulario a través de AJAX
                document.getElementById("editarEmpleadoForm").addEventListener("submit", function(event) {
                    event.preventDefault(); // Evitar el envío del formulario por defecto

                    var formData = new FormData(this);

                    // Enviar los datos del formulario a través de AJAX
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "guardar_edicion.php");
                    xhr.onload = function() {
                        if (xhr.status === 200) {
                            // Obtener la respuesta del servidor
                            var response = xhr.responseText;
                            // Mostrar mensaje de éxito si la respuesta indica éxito
                            if (response.trim() === "success") {
                                alert("Los datos se han actualizado correctamente.");
                                // Redirigir a la lista de empleados después de 5 segundos
                                setTimeout(function() {
                                    window.location.href = 'empleados_lista.php';
                                }, 3000);
                            } else {
                                // Mostrar mensaje de error si la respuesta no indica éxito
                                //alert("Hubo un error al actualizar los datos: " + response);
                            }
                        } else {
                            // Mostrar mensaje de error si la solicitud no se completó correctamente
                            alert("Hubo un error al actualizar los datos. Por favor, inténtalo de nuevo.");
                        }
                    };
                    xhr.send(formData);
                });

                // Función para validar el formulario antes de enviarlo
                function validarFormulario() {
                    var nombre = document.forms["editarEmpleadoForm"]["nombre"].value;
                    var apellidos = document.forms["editarEmpleadoForm"]["apellidos"].value;
                    var correo = document.forms["editarEmpleadoForm"]["correo"].value;
                    var rol = document.forms["editarEmpleadoForm"]["rol"].value;

                    if (nombre == "" || apellidos == "" || correo == "" || rol == "0" ) {
                        mostrarError("Faltan campos por llenar");
                        return false;
                    }
                    return true;
                }

                // Función para mostrar mensajes de error
                function mostrarError(mensaje) {
                    var errorMessage = document.getElementById("error-message");
                    errorMessage.textContent = mensaje;
                    setTimeout(function() {
                        errorMessage.textContent = "";
                    }, 3000); // Mostrar durante 3 segundos
                }

                // Función para cancelar la edición y regresar a la lista de empleados
                function cancelarEdicion() {
                    window.location.href = 'empleados_lista.php';
                }

                // Función para validar el correo electrónico
                function validarCorreo() {
                    var correo = $('#correo').val();

                    // Enviar una solicitud AJAX al archivo validar_correo.php
                    $.ajax({
                        url: 'validar_correo.php',
                        method: 'POST',
                        data: { correo: correo },
                        success: function(response) {
                            if (response === 'existe') {
                                mostrarError("El correo electrónico ya está registrado");
                                $('#correo').val("<?php echo $empleado['correo']; ?>");
                                $('#correo_repetido').val("true");
                            }
                        }
                    });
                }
            </script>
        </body>
        </html>

            <?php
        } else {
            echo "No se encontró ningún empleado con el ID proporcionado.";
        }
        
        // Cerrar la sentencia
        $stmt->close();
    } else {
        echo "Error al preparar la consulta: " . $conexion->error;
    }
}

// Cerrar la conexión
$conexion->close();
?>