<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$accion = $_POST['accion'] ?? '';
$producto_id = (int)($_POST['producto_id'] ?? 0);
$usuario_id = $_SESSION['usuario_id'];
$pagina_origen = $_SERVER['HTTP_REFERER'] ?? 'index.php';

if ($producto_id > 0) {
    
    if ($accion == 'agregar') {
        $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (usuario_id, producto_id) VALUES (?, ?)");
        $stmt->execute([$usuario_id, $producto_id]);
    }
    elseif ($accion == 'eliminar') {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE usuario_id = ? AND producto_id = ?");
        $stmt->execute([$usuario_id, $producto_id]);
    }
}

header("Location: $pagina_origen");
exit;
?>