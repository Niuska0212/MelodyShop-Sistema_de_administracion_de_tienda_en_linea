<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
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
            background-color: #faccd7; /* Color de fondo del encabezado */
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

        .boton-ver-detalles,
        .boton-editar,
        .boton-eliminar,
        .boton-agregar {
            background-color: #f98eaa;
            color: white;
            border: none;
            padding: 8px 10px; /* Ajuste el espacio del padding aquí */
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block; /* Para permitir el ajuste del margen */
            margin-bottom: 10px; /* Margen inferior para el botón agregar */
        }

        .boton-ver-detalles:hover,
        .boton-editar:hover,
        .boton-eliminar:hover,
        .boton-agregar:hover {
            background-color: #f62e70;
        }

        .fila.header {
            background-color: #f98eaa; /* Color azul */
            color: white; /* Texto en color blanco */
        }

        .eliminado {
            background-color: #f8d7da !important; /* Color de fondo rojo claro */
            color: #721c24 !important; /* Color de texto rojo oscuro */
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


// Consulta para obtener solo los productos no eliminados
$sql = "SELECT * FROM productos WHERE eliminado = 0";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $cantidad_productos = $result->num_rows;
    // Mostrar la tabla de productos si hay resultados
    echo "<h2>Listado de productos ($cantidad_productos)</h2>";
    echo "<div class='tabla'>";
    echo "<div class='fila header'>";
    echo "<div class='columna id'>ID</div>";
    echo "<div class='columna nombre'>Nombre</div>";
    echo "<div class='columna codigo'>Código</div>";
    echo "<div class='columna costo'>Costo</div>";
    echo "<div class='columna stock'>Stock</div>";
    echo "<div class='columna ver-detalles'>Ver Detalles</div>";
    echo "<div class='columna editar'>Editar</div>";
    echo "<div class='columna eliminar'>Eliminar</div>";
    echo "</div>";
    
    // Mostrar cada fila de productos
    while($row = $result->fetch_assoc()) {
        // Determinar si el producto está marcado como eliminado y aplicar la clase correspondiente
        $clase_eliminado = ($row["eliminado"] == 1) ? "eliminado" : "";
        
        echo "<div class='fila $clase_eliminado'>";
        echo "<div class='columna id'>" . $row["id"] . "</div>";
        echo "<div class='columna nombre'>" . $row["nombre"] . "</div>";  
        echo "<div class='columna codigo'>" . $row["codigo"] . "</div>";
        echo "<div class='columna costo'>" . $row["costo"] . "</div>";
        echo "<div class='columna stock'>" . $row["stock"] . "</div>";
        // Columna para ver detalles del producto
        echo "<div class='columna ver-detalles'>
                <a href='detalle_producto.php?id_producto=".$row["id"]."' class='boton-ver-detalles'>Ver Detalles</a>
            </div>";
        // Columna para editar el producto
        echo "<div class='columna editar'>
                <a href='editar_producto.php?id_producto=".$row["id"]."' class='boton-editar'>Editar</a>
            </div>";
        // Columna para eliminar el producto
        echo "<div class='columna eliminar'>
                <form id='form_eliminar_".$row["id"]."' method='post'> 
                    <input type='hidden' name='id_producto' value='".$row["id"]."'>
                    <button type='submit' name='eliminar_producto' class='boton-eliminar' data-id='".$row["id"]."'>Eliminar</button>
                </form>
            </div>";
        echo "</div>";
    }
    
    echo "</div>"; // Cierre de la tabla
} else {
    echo "No se encontraron productos";
}

// Cerrar la conexión
$conexion->close();
?>

<!-- Botón para agregar un nuevo producto -->
<a href="subir_producto.html" class="boton-agregar" >Agregar Producto</a>

<!-- Agregar jQuery -->
<script src="jquery-3.3.1.min.js"></script>

<!-- Script de AJAX -->
<script>
$(".boton-eliminar").click(function(event){
    // Evitar el comportamiento predeterminado del formulario (recargar la página)
    event.preventDefault();
    
    var id_producto = $(this).data("id");
    
    if(confirm("¿Estás seguro de que deseas eliminar este producto?")){
        $.ajax({
            url: "eliminar_producto.php",
            type: "POST",
            data: { id_producto: id_producto },
            success: function(response){
                if(response.trim() === "success"){
                    // Agregar la clase 'eliminado' a la fila correspondiente
                    $("#form_eliminar_" + id_producto).closest(".fila").addClass("eliminado");
                    alert("Producto eliminado correctamente");
                } else {
                    alert("Error al eliminar producto: " + response);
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
