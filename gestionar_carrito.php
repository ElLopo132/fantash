<?php
require_once 'includes/db_connect.php';

$pagina_origen = $_POST['pagina_origen'] ?? 'index.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php?redirect=' . urlencode($pagina_origen));
    exit;
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$accion = $_POST['accion'] ?? '';
$producto_id = (int)($_POST['producto_id'] ?? 0);
$cantidad = (int)($_POST['cantidad'] ?? 1);

if ($producto_id > 0) {
    if ($accion == 'agregar') {
        if (isset($_SESSION['carrito'][$producto_id])) {
            $_SESSION['carrito'][$producto_id] += $cantidad;
        } else {
            $_SESSION['carrito'][$producto_id] = $cantidad;
        }
    }
    
    elseif ($accion == 'eliminar') {
        unset($_SESSION['carrito'][$producto_id]);
    }
    
    elseif ($accion == 'actualizar') {
        if ($cantidad > 0) {
            $_SESSION['carrito'][$producto_id] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$producto_id]);
        }
    }
}

header("Location: $pagina_origen");
exit;
?>