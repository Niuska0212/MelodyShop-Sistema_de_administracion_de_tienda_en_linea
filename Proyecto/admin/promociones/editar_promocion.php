<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Verificar si se ha enviado el ID del producto a editar
if(isset($_GET["id_promocion"])) {
    $id_promocion = $_GET["id_promocion"];
    // Consultar los datos del producto seleccionado
    $sql = "SELECT * FROM promociones WHERE id = ?";
    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("i", $id_promocion);
        // Ejecutar la sentencia
        $stmt->execute();
        // Obtener el resultado de la consulta
        $result = $stmt->get_result();
        // Verificar si se obtuvieron resultados
        if($result->num_rows > 0) {
            // Obtener los datos del producto
            $promocion = $result->fetch_assoc();
            
            // Mostrar el formulario para editar los datos del producto
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../jquery-3.3.1.min.js"></script>
    <?php include '../sesion.php'; ?>
    <title>Editar Producto</title>
    <style>
        /* Estilos CSS */
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .formulario-container {
            width: 400px;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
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
        .formulario-container textarea,
        .formulario-container input[type="number"] {
            width: 90%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .formulario-container input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .formulario-container input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .error-message {
            color: red;
            margin-top: 5px;
            font-size: 0.8em;
            text-align: center;
        }

        .btn-regresar {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: center;
            text-decoration: none;
            display: block;
            width: 100%;
            margin-top: 10px;
        }

        .btn-regresar:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="formulario-container">
        <h2>Editar Producto</h2>
        <!-- Div para mostrar mensajes de error -->
        <div id="error-message" class="error-message"></div>
        <form id="editarProductoForm" action="procesar_Edicion_promociones.php" method="POST" enctype="multipart/form-data" onsubmit="return validarFormulario()">
            <input type="hidden" name="id_promocion" value="<?php echo $promocion['id']; ?>">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $promocion['nombre']; ?>">
            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen" id="imagen">
            <input type="submit" value="Guardar Cambios">
        </form>
        <button class="btn-regresar" onclick="regresar()">Regresar</button>
    </div>
    <script src="jquery-3.3.1.min.js"></script>
    <script>
        // Función para validar el formulario antes de enviarlo
        function validarFormulario() {
            var nombre = document.getElementById("nombre").value;
            var imagenInput = document.getElementById("imagen");

            // Verificar si se ha realizado algún cambio
            if (nombre === "<?php echo $promocion['nombre']; ?>" && imagenInput.files.length === 0) {
                mostrarError("No se realizó ningún cambio.");
                return false;
            }

            // Si se han realizado cambios, enviar el formulario
            enviarFormulario();
            return false;
        }


        // Función para enviar el formulario en segundo plano
        function enviarFormulario() {
            var formData = new FormData(document.getElementById('editarProductoForm'));

            $.ajax({
                url: 'procesar_Edicion_promociones.php',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response === 'success') {
                        // La actualización se realizó correctamente
                        alert('Los cambios se guardaron exitosamente.');
                        regresarALista(); // Redirigir al usuario a lista_promociones.php
                    } else {
                        // Hubo un error al ejecutar la consulta
                        alert('Error al guardar los cambios: ' + response);
                    }
                }
            });
        }

        // Función para mostrar mensajes de error
        function mostrarError(mensaje) {
            var errorMessage = document.getElementById("error-message");
            errorMessage.textContent = mensaje;
            setTimeout(function() {
                errorMessage.textContent = "";
            }, 3000); // Mostrar durante 3 segundos
        }

        // Función para redirigir a la página de lista_promociones.php
        function regresar() {
            window.location.href = 'lista_promociones.php';
        }

        // Función para redirigir a la página de lista_promociones.php después de 2 segundos
        function regresarALista() {
            setTimeout(function() {
                window.location.href = 'lista_promociones.php';
            }, 2000); 
        }
    </script>
</body>
</html>

<?php
        } else {
            echo "No se encontró ningún producto con el ID proporcionado.";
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
