<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .menu {
      background-color: white; /* Cambio de color de fondo */
      overflow: hidden;
      box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2); /* Agregando sombra */
    }
    .menu a {
      float: left;
      display: block;
      color: #333; /* Cambio de color de texto */
      text-align: center;
      padding: 14px 16px;
      text-decoration: none;
    }
    .menu a:hover {
      background-color: #eee; /* Cambio de color de fondo en hover */
    }
    .menu .user {
      float: right;
      padding: 14px 16px;
    }
    .menu .user a {
      padding: 0; /* Elimina el padding del enlace para cerrar sesión */
      margin-right: 10px;
    }
  </style>
</head>
<body>

<?php
// Verificar si la sesión no está activa antes de iniciarla
if (!isset($_SESSION)) {
    session_start();
}

// Verificar si el usuario ha iniciado sesión y el nombre de usuario está establecido en la sesión
if (isset($_SESSION["nombre_usuario"])) {
    // Obtener el nombre de usuario de la sesión
    $nombre_usuario = $_SESSION["nombre_usuario"];
}
?>

<div class="menu">
  <div>
    <a href="/admin/bienvenido.php">INICIO</a>
    <a href="/admin/administrador/empleados_lista.php">EMPLEADOS</a>
    <a href="/admin/productos/productos_lista.php">PRODUCTOS</a>
    <a href="/admin/promociones/lista_promociones.php">PROMOCIONES</a>
    <a href="/admin/pedidos/pedidos_lista.php">PEDIDOS</a>
  </div>
  <div class="user">
    <span>BIENVENIDO <?php echo $_SESSION["nombre_usuario"]; ?> </span>
    <a href="/admin/salir.php">CERRAR SESIÓN</a>
  </div>
</div>


<script>
document.querySelectorAll('.menu a').forEach(function(el) {
  el.addEventListener('click', function(event) {
    var currentUrl = window.location.href;
    var targetUrl = el.href;
    // Normalizar las URL eliminando las barras inclinadas al final y convirtiendo todo a minúsculas
    currentUrl = currentUrl.replace(/\/+$/, '').toLowerCase();
    targetUrl = targetUrl.replace(/\/+$/, '').toLowerCase();
    if (currentUrl === targetUrl) {
      event.preventDefault();
    }
  });
});
</script>


</body>
</html>
