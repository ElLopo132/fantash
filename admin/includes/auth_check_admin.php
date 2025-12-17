<?php
require_once __DIR__ . '/../../includes/db_connect.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: ../login.php'); 
    exit;
}

$admin_nombre = $_SESSION['usuario_nombre'];
?>