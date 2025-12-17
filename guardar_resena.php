<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['usuario_id'];
    $pid = $_POST['producto_id'];
    $calificacion = (int)$_POST['calificacion'];
    $comentario = trim($_POST['comentario']);
    
    if ($calificacion < 1 || $calificacion > 5) die("Calificación inválida");
    if (empty($comentario)) die("El comentario no puede estar vacío");

    try {
        $stmt = $pdo->prepare("INSERT INTO resenas (producto_id, usuario_id, calificacion, comentario) VALUES (?, ?, ?, ?)");
        $stmt->execute([$pid, $uid, $calificacion, $comentario]);
        
        header("Location: producto.php?id=$pid&msg=resena_ok");
        exit;

    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>