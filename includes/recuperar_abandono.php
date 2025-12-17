<?php

if (isset($_SESSION['usuario_id'])) {
    $uid = $_SESSION['usuario_id'];

    try {
        $stmt = $pdo->prepare("
            SELECT id FROM ordenes 
            WHERE usuario_id = ? 
            AND estado = 'Pendiente_Pago' 
            AND (mp_status IS NULL OR mp_status = '')
        ");
        $stmt->execute([$uid]);
        $ordenes_abandonadas = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if ($ordenes_abandonadas) {
            
            if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

            foreach ($ordenes_abandonadas as $orden_id) {
                
                $stmtItems = $pdo->prepare("SELECT producto_id, cantidad FROM detalle_orden WHERE orden_id = ?");
                $stmtItems->execute([$orden_id]);
                $items = $stmtItems->fetchAll();

                foreach ($items as $item) {
                    $pid = $item['producto_id'];
                    $cantidad_orden = $item['cantidad'];

                    try {
                        $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?")->execute([$cantidad_orden, $pid]);
                    } catch (Exception $e) { }
                    
                    if (!isset($_SESSION['carrito'][$pid])) {
                        $_SESSION['carrito'][$pid] = $cantidad_orden;
                    } else {
                    }
                }

                $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
                $pdo->prepare("DELETE FROM detalle_orden WHERE orden_id = ?")->execute([$orden_id]);
                $pdo->prepare("DELETE FROM ordenes WHERE id = ?")->execute([$orden_id]);
                $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
            }
        }

    } catch (Exception $e) {
        error_log("Error en recuperación: " . $e->getMessage());
    }
}
?>