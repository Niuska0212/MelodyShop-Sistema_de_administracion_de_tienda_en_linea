<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
    <?php include '../sesion.php'; ?> <!-- Incluir archivo de sesión -->
    <?php include '../menu.php'; ?>
    <style>
        body {
            text-align: center; /* Centra todo el contenido del body */
        }

        .tabla {
            width: 80%;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-collapse: collapse;
            overflow: hidden; /* Oculta el contenido que se sale de los bordes redondeados */
            max-height: 420px;
            overflow-y: auto; /* Barra de desplazamiento vertical */
            border-top-left-radius: 10px; /* Bordes redondos en la esquina superior izquierda */
            border-top-right-radius: 10px; /* Bordes redondos en la esquina superior derecha */
            border-bottom-left-radius: 10px; /* Bordes redondos en la esquina inferior izquierda */
            border-bottom-right-radius: 10px; /* Bordes redondos en la esquina inferior derecha */
            box-shadow: 4px 4px 6px rgba(0, 0, 0, 0.1); /* Sombra bonita */
        }

        .fila {
            background-color: #ffffff; /* Color de fondo de las filas */
            display: table-row;
        }

        .fila.header {
            background-color: #007bff; /* Color de fondo del encabezado */
            color: white; /* Color del texto del encabezado */
        }

        .columna {
            display: table-cell;
            padding: 8px;
            border-bottom: 1px solid #ddd; /* Borde inferior de las celdas */
            display: table-cell;
            text-align: center;
            vertical-align: middle;              
        }

        .columna.id {
            width: 5%; /* Ancho de la columna ID */
        }

        .columna.ver-detalles,
        .columna.editar,
        .columna.eliminar {
            width: 10%; /* Ancho de las columnas de botones */
        }

        .boton-agregar {
            background-color: #c27cb5; /* Fondo azul */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px; /* Espacio entre la tabla y el botón */
        }

        .boton-agregar:hover {
            background-color: #a3629f; /* Cambio de color al pasar el ratón */
        }
        
        .boton-editar,
        .boton-ver-detalle,
        .boton-eliminar {
            background-color: #c27cb5;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        .boton-editar:hover,
        .boton-ver-detalle:hover,
        .boton-eliminar:hover {
            background-color: #a3629f;
        }

        .fila.header {
            background-color: #c27cb5; /* Color morado */
            color: white; /* Texto en color blanco */
        }

        .eliminado {
            background-color: #f8d7da; /* Color de fondo rojo claro */
            color: #721c24; /* Color de texto rojo oscuro */
        }
    </style>

</head>
<body>
<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "empresa");

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Array para mapear los números de rol a sus nombres
$roles = array(
    1 => "Gerente",
    2 => "Ejecutivo"
);


// Consulta para obtener empleados no eliminados
$sql = "SELECT * FROM empleados WHERE eliminado = 0";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    // Contar la cantidad de empleados obtenidos
    $cantidad_empleados = $result->num_rows;
    
    // Mostrar el título de la sección con la cantidad de empleados obtenidos
    echo "<h2 class='titulo'>Listado de empleados ($cantidad_empleados)</h2>";
    
    // Mostrar la tabla de empleados si hay resultados
    echo "<div class='tabla'>";
    echo "<div class='fila header'>";

        echo "<div class='columna id'>ID</div>";
        echo "<div class='columna nombre'>Nombre</div>";
        echo "<div class='columna apellidos'>Apellido</div>";
        echo "<div class='columna correo'>Correo</div>";
        echo "<div class='columna rol'>Rol</div>";
        echo "<div class='columna ver-detalles'>Ver Detalles</div>";
        echo "<div class='columna editar'>Editar</div>";
        echo "<div class='columna eliminar'>Eliminar</div>";
    echo "</div>";
    
    // Mostrar cada fila de empleados
    while($row = $result->fetch_assoc()) {
        // Determinar si el empleado está marcado como eliminado y aplicar la clase correspondiente
        $clase_eliminado = ($row["eliminado"] == 1) ? "eliminado" : "";
        
        echo "<div class='fila $clase_eliminado'>";
        echo "<div class='columna id'>" . $row["id"] . "</div>";
        echo "<div class='columna nombre'>" . $row["nombre"] . "</div>";  
        echo "<div class='columna apellidos'>" . $row["apellidos"] . "</div>";
        echo "<div class='columna correo'>" . $row["correo"] . "</div>";
        // Obtener el nombre del rol usando el array de roles
        echo "<div class='columna rol'>" . $roles[$row["rol"]] . "</div>";
        //columna boton para ver detalles del empleado
        echo "<div class='columna ver-detalles'>
            <form action='detalle_empleado.php' method='GET'> 
                <input type='hidden' name='id_empleado' value='$row[id]'>
                <input type='submit' value='Ver Detalle' class='boton-ver-detalle'>
            </form>
            </div>";
            //boton para editar
            echo "<div class='columna editar'>
            <form action='editar_empleado.php' method='GET'> 
                <a href='editar_empleado.php?id_empleado=".$row["id"]."' class='boton-editar'>Editar</a>
            </form>
            </div>";
        // Botón para eliminar el empleado
        echo "<div class='columna eliminar'>
            <form id='form_eliminar_".$row["id"]."' method='post'> 
                <input type='hidden' name='id_empleado' value='".$row["id"]."'>
                <button type='submit' name='eliminar_empleado' class='boton-eliminar' data-id='".$row["id"]."'>Eliminar</button>
            </form>
        </div>";

        echo "</div>";
    }
    
    echo "</div>"; // Cierre de la tabla
    echo "</div>"; // Cierre del contenedor de la tabla
} else {
    echo "No se encontraron empleados";
}


// Cerrar la conexión
$conexion->close();
?>

<!-- Botón para agregar un nuevo empleado -->
<button class="boton-agregar" onclick="window.location.href = 'empleado_alta.php'">Agregar Nuevo Empleado</button>
<!-- Agregar jQuery -->
<script src="../jquery-3.3.1.min.js"></script>

<!-- Script de AJAX -->
<script>
$(".boton-eliminar").click(function(event){
    // Evitar el comportamiento predeterminado del formulario (recargar la página)
    event.preventDefault();
    
    var id_empleado = $(this).data("id");
    
    if(confirm("¿Estás seguro de que deseas eliminar este empleado?")){
        $.ajax({
            url: "baja_empleado.php", // Ruta al script de eliminación
            type: "POST",
            data: { id_empleado: id_empleado }, // Enviar el ID del empleado a eliminar
            success: function(response){
                if(response.trim() === "success"){
                    // Agregar la clase 'eliminado' a la fila correspondiente
                    $("#form_eliminar_" + id_empleado).closest(".fila").addClass("eliminado");
                    alert("Empleado eliminado correctamente");
                } else {
                    alert("Error al eliminar empleado: " + response);
                }
            },
            error: function(xhr, status, error){
                alert("Error al procesar la solicitud AJAX: " + error);
            }
        });
    }
});

</script>
</body>
</html>