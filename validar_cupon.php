<?php
require_once 'includes/db_connect.php';

$accion = $_POST['accion'] ?? '';

if ($accion == 'aplicar') {
    $codigo = strtoupper(trim($_POST['codigo_cupon']));
    $hoy = date('Y-m-d');

    $stmt = $pdo->prepare("SELECT * FROM cupones WHERE codigo = ? AND fecha_expira >= ? AND activo = 1");
    $stmt->execute([$codigo, $hoy]);
    $cupon = $stmt->fetch();

    if ($cupon) {
        $_SESSION['cupon'] = [
            'codigo' => $cupon['codigo'],
            'tipo' => $cupon['tipo'],
            'valor' => $cupon['valor']
        ];
        header('Location: checkout.php?msg=cupon_ok');
    } else {
        unset($_SESSION['cupon']);
        header('Location: checkout.php?err=cupon_invalido');
    }
} 
elseif ($accion == 'quitar') {
    unset($_SESSION['cupon']);
    header('Location: checkout.php');
}
exit;
?>