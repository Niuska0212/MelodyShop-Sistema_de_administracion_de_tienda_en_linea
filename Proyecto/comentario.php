<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_receta = $_POST['id_receta'];
    $id_usuario = $_POST['id_usuario'];
    $comentario = $_POST['comentario'];

    if (empty($id_receta) || empty($id_usuario) || empty($comentario)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
        exit;
    }

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=CookandShare", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query_insert_comentario = "INSERT INTO comentarios (id_receta, id_usuario, comentario) VALUES (?, ?, ?)";
        $statement_insert_comentario = $pdo->prepare($query_insert_comentario);
        $result = $statement_insert_comentario->execute([$id_receta, $id_usuario, $comentario]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Comentario guardado exitosamente.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar el comentario.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método de solicitud no válido.']);
}
?>
