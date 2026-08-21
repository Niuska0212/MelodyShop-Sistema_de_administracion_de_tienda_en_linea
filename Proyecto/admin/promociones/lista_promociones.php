<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include '../menu.php'; ?>
    <?php include '../sesion.php'; ?>
    <title>Promociones</title>
    <!-- Estilos -->
    <style>
        body {
            text-align: center;
        }

        .tabla {
            width: 50%;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-collapse: collapse;
            overflow: hidden;
            max-height: 420px;
            overflow-y: auto;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
            box-shadow: 4px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .fila {
            background-color: #ffffff;
            display: table-row;
        }

        .fila.header {
            background-color: #007bff;
            color: white;
        }

        .columna {
            display: table-cell;
            padding: 8px;
            border-bottom: 1px solid #ddd;
            display: table-cell;
            text-align: center;
            vertical-align: middle;              
        }

        .columna.id {
            width: 5%;
        }

        .columna.ver-detalles,
        .columna.editar,
        .columna.eliminar {
            width: 15%;
        }

        .boton-ver-detalles,
        .boton-editar,
        .boton-eliminar,
        .boton-agregar {
            background-color: #a0d8ee;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }

        .boton-ver-detalles:hover,
        .boton-editar:hover,
        .boton-eliminar:hover,
        .boton-agregar:hover {
            background-color: #54c1ef;
        }

        .fila.header {
            background-color: #a0d8ee;
            color: white;
        }

        .eliminado {
            background-color: #f8d7da !important;
            color: #721c24 !important;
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

// Consulta para obtener solo las promociones no eliminadas
$sql = "SELECT id, nombre, eliminado FROM promociones WHERE eliminado = 0";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $cantidad_promociones = $result->num_rows;
    // Mostrar la tabla de promociones si hay resultados
    echo "<h2>Listado de promociones ($cantidad_promociones)</h2>";
    echo "<div class='tabla'>";
    echo "<div class='fila header'>";
    echo "<div class='columna id'>ID</div>";
    echo "<div class='columna nombre'>Nombre</div>";
    echo "<div class='columna ver-detalles'>Ver Detalles</div>";
    echo "<div class='columna editar'>Editar</div>";
    echo "<div class='columna eliminar'>Eliminar</div>";
    echo "</div>";
    
    // Mostrar cada fila de promociones
    while($row = $result->fetch_assoc()) {
        // Determinar si la promoción está marcada como eliminada y aplicar la clase correspondiente
        $clase_eliminado = ($row["eliminado"] == 1) ? "eliminado" : "";
        
        echo "<div class='fila $clase_eliminado'>";
        echo "<div class='columna id'>" . $row["id"] . "</div>";
        echo "<div class='columna nombre'>" . $row["nombre"] . "</div>";  
        // Columna para ver detalles de la promoción
        echo "<div class='columna ver-detalles'>
                <a href='detalle_promocion.php?id_promocion=".$row["id"]."' class='boton-ver-detalles'>Ver Detalles</a>
            </div>";
        // Columna para editar la promoción
        echo "<div class='columna editar'>
                <a href='editar_promocion.php?id_promocion=".$row["id"]."' class='boton-editar'>Editar</a>
            </div>";
        // Columna para eliminar la promoción
        echo "<div class='columna eliminar'>
                <form id='form_eliminar_".$row["id"]."' method='post'> 
                    <input type='hidden' name='id_promocion' value='".$row["id"]."'>
                    <button type='submit' name='eliminar_promocion' class='boton-eliminar' data-id='".$row["id"]."'>Eliminar</button>
                </form>
            </div>";
        echo "</div>";
    }
    
    echo "</div>"; // Cierre de la tabla
} else {
    echo "No se encontraron promociones";
}

// Cerrar la conexión
$conexion->close();
?>

<!-- Botón para agregar una nueva promoción -->
<a href="crear_promocion.php" class="boton-agregar" >Agregar Promoción</a>

<!-- Agregar jQuery -->
<script src="../jquery-3.3.1.min.js"></script>

<!-- Script de AJAX -->
<script>
$(".boton-eliminar").click(function(event){
    // Evitar el comportamiento predeterminado del formulario (recargar la página)
    event.preventDefault();
    
    var id_promocion = $(this).data("id");
    
    if(confirm("¿Estás seguro de que deseas eliminar esta promoción?")){
        $.ajax({
            url: "eliminar_promocion.php",
            type: "POST",
            data: { id_promocion: id_promocion },
            success: function(response){
                if(response.trim() === "success"){
                    // Agregar la clase 'eliminado' a la fila correspondiente
                    $("#form_eliminar_" + id_promocion).closest(".fila").addClass("eliminado");
                    alert("Promoción eliminada correctamente");
                } else {
                    alert("Error al eliminar promoción: " + response);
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
