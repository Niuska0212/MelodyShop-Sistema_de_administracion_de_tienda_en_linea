<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Verificar si se ha enviado el ID del producto a editar
if(isset($_GET["id_producto"])) {
    $id_producto = $_GET["id_producto"];
    // Consultar los datos del producto seleccionado
    $sql = "SELECT * FROM productos WHERE id = ?";
    // Preparar la sentencia
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        // Vincular los parámetros
        $stmt->bind_param("i", $id_producto);
        // Ejecutar la sentencia
        $stmt->execute();
        // Obtener el resultado de la consulta
        $result = $stmt->get_result();
        // Verificar si se obtuvieron resultados
        if($result->num_rows > 0) {
            // Obtener los datos del producto
            $producto = $result->fetch_assoc();
            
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
            height: 120vh;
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
        .formulario-container input[type="button"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .formulario-container input[type="button"]:hover {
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
        <form id="editarProductoForm" action="procesar_edicion_producto.php" method="POST" enctype="multipart/form-data" onsubmit="return validarFormulario()">
            <input type="hidden" name="id_producto" value="<?php echo $producto['id']; ?>">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $producto['nombre']; ?>">
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?php echo $producto['codigo']; ?>" onchange="verificarCodigo()">
            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="4"><?php echo $producto['descripcion']; ?></textarea>
            <label for="costo">Costo:</label>
            <input type="number" id="costo" name="costo" value="<?php echo $producto['costo']; ?>">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="<?php echo $producto['stock']; ?>">
            <label for="imagen">Imagen:</label>
            <input type="file" name="imagen" id="imagen">
            <input type="button" value="Guardar Cambios" onclick="guardarCambios()">
        </form>
        <button class="btn-regresar" onclick="regresar()">Regresar</button>
    </div>

    <script>
        // Variables para almacenar los valores originales de los campos
        var nombreOriginal = "<?php echo $producto['nombre']; ?>";
        var codigoOriginal = "<?php echo $producto['codigo']; ?>";
        var descripcionOriginal = "<?php echo $producto['descripcion']; ?>";
        var costoOriginal = "<?php echo $producto['costo']; ?>";
        var stockOriginal = "<?php echo $producto['stock']; ?>";

        // Función para validar el formulario antes de enviarlo

        function validarFormulario() {
            var nombre = document.getElementById("nombre").value;
            var codigo = document.getElementById("codigo").value;
            var descripcion = document.getElementById("descripcion").value;
            var costo = document.getElementById("costo").value;
            var stock = document.getElementById("stock").value;
            var imagenActual = "<?php echo $producto['archivo']; ?>"; // Obtener el nombre del archivo de imagen actual

            // Verificar si se han realizado cambios en los campos
            if (
                nombre === nombreOriginal &&
                codigo === codigoOriginal &&
                descripcion === descripcionOriginal &&
                costo === costoOriginal &&
                stock === stockOriginal &&
                !document.getElementById("imagen").files.length // Verificar si no se ha seleccionado un archivo de imagen nuevo
            ) {
                mostrarError("No se realizó ningún cambio.");
                return false;
            }

            // Verificar si se ha seleccionado un archivo de imagen nuevo
            if (document.getElementById("imagen").files.length) {
                // Obtener el nombre del archivo de imagen nuevo
                var imagenNuevo = document.getElementById("imagen").files[0].name;

                // Verificar si el archivo de imagen nuevo es diferente al archivo de imagen actual
                if (imagenNuevo === imagenActual) {
                    // No se ha seleccionado un archivo de imagen nuevo
                    mostrarError("No se realizó ningún cambio.");
                    return false;
                }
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

        // Función para regresar a la página de productos_lista.php
        function regresar() {
            window.location.href = 'productos_lista.php';
        }

        // Función para verificar el código cuando cambia
        function verificarCodigo() {
            var codigo = document.getElementById("codigo").value;

            // Verificar si el código ha cambiado
            if (codigo !== codigoOriginal) {
                // Realizar la verificación del código mediante AJAX
                $.ajax({
                    url: 'verificar_codigo.php',
                    method: 'POST',
                    data: { codigo: codigo },
                    success: function(response) {
                        if (response === 'El código del producto ya está en uso.') {
                            // Mostrar mensaje de error y restaurar el código original
                            mostrarError(response);
                            document.getElementById("codigo").value = codigoOriginal;
                        }
                    }
                });
            }
        }

        // Función para guardar los cambios en el producto
        function guardarCambios() {
            if (validarFormulario()) {
                var formData = new FormData(document.getElementById('editarProductoForm'));

                $.ajax({
                    url: 'procesar_edicion_producto.php',
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response === 'success') {
                            // La actualización se realizó correctamente
                            alert('Los cambios se guardaron exitosamente.');
                        } else {
                            // Hubo un error al ejecutar la consulta
                            alert('Error al guardar los cambios: ' + response);
                        }
                    }
                });
            }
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