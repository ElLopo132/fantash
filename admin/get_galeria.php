<?php
require_once '../includes/db_connect.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM imagenes_producto WHERE producto_id = ?");
$stmt->execute([$id]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>