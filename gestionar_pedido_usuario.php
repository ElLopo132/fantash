<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['usuario_id'];
$orden_id = $_POST['orden_id'] ?? 0;
$accion = $_POST['accion'] ?? '';

if ($orden_id <= 0 || empty($accion)) {
    header("Location: perfil.php");
    exit;
}

try {

    if ($accion == 'cancelar') {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT id, estado FROM ordenes WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$orden_id, $uid]);
        $orden = $stmt->fetch();

        if ($orden && $orden['estado'] == 'Pendiente_Pago') {
            
            $stmtItems = $pdo->prepare("SELECT producto_id, cantidad FROM detalle_orden WHERE orden_id = ?");
            $stmtItems->execute([$orden_id]);
            $items = $stmtItems->fetchAll();

            if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

            $stmtStock = $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");

            foreach ($items as $item) {
                $pid = $item['producto_id'];
                $qty = $item['cantidad'];

                $stmtStock->execute([$qty, $pid]);

                if (!isset($_SESSION['carrito'][$pid])) {
                    $_SESSION['carrito'][$pid] = $qty;
                }
            }

            $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
            $pdo->prepare("DELETE FROM detalle_orden WHERE orden_id = ?")->execute([$orden_id]);
            $pdo->prepare("DELETE FROM ordenes WHERE id = ?")->execute([$orden_id]);
            $pdo->exec("SET FOREIGN_KEY_CHECKS=1");

            $pdo->commit();

            header("Location: carrito.php");
            exit;

        } else {
            throw new Exception("Esta orden no se puede cancelar.");
        }
    }

    elseif ($accion == 'devolver') {
        $motivo = $_POST['motivo'] ?? 'Sin especificar';

        $stmt = $pdo->prepare("SELECT id, estado FROM ordenes WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$orden_id, $uid]);
        $orden = $stmt->fetch();

        if ($orden && $orden['estado'] == 'Entregado') {
            
            $stmtDev = $pdo->prepare("UPDATE ordenes SET estado_devolucion = 'Solicitada', motivo_devolucion = ? WHERE id = ?");
            $stmtDev->execute([$motivo, $orden_id]);

            header("Location: detalle_pedido.php?id=$orden_id&msg=dev_solicitada");
            exit;
        } else {
            throw new Exception("Solo se pueden devolver pedidos entregados.");
        }
    }

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die("Error al procesar la solicitud: " . $e->getMessage());
}

header("Location: perfil.php");
exit;
?>