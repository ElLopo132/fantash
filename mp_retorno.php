<?php
require_once 'includes/header.php';

$status = $_GET['collection_status'] ?? $_GET['status'] ?? '';
$external_ref = $_GET['external_reference'] ?? null;
$payment_id = $_GET['collection_id'] ?? $_GET['payment_id'] ?? null;
$payment_type = $_GET['payment_type'] ?? '';

$titulo = "Estado Desconocido";
$mensaje = "No recibimos respuesta del procesador de pagos.";
$icono = "bi-question-circle";
$color_texto = "text-secondary";
$color_borde = "border-secondary";
$mostrar_boton_reintentar = false;

if ($external_ref) {
    try {
        if ($status == 'approved') {
            $titulo = "¡PAGO EXITOSO!";
            $mensaje = "Tu compra ha sido procesada correctamente. Te hemos enviado un correo de confirmación.";
            $icono = "bi-check-circle-fill";
            $color_texto = "text-success";
            $color_borde = "border-success";
            
            $stmt = $pdo->prepare("UPDATE ordenes SET estado = 'Procesando', mp_status = ?, mp_payment_id = ? WHERE id = ?");
            $stmt->execute([$status, $payment_id, $external_ref]);
            unset($_SESSION['carrito']); 
        } 
        
        elseif ($status == 'pending' || $status == 'in_process') {
            $titulo = "PAGO PENDIENTE";
            if ($payment_type == 'ticket') {
                $mensaje = "Tu ticket ha sido generado. Recuerda pagar para que enviemos tu pedido.";
            } else {
                $mensaje = "Estamos procesando tu pago. Te avisaremos en cuanto se acredite.";
            }
            $icono = "bi-clock-history";
            $color_texto = "text-warning";
            $color_borde = "border-warning";
            
            $stmt = $pdo->prepare("UPDATE ordenes SET estado = 'Pendiente_Pago', mp_status = ?, mp_payment_id = ? WHERE id = ?");
            $stmt->execute([$status, $payment_id, $external_ref]);
            unset($_SESSION['carrito']);
        } 
        
        elseif ($status == 'failure' || $status == 'rejected' || empty($status) || $status == 'null') {
            
            if (empty($status) || $status == 'null') {
                $titulo = "PAGO NO COMPLETADO";
                $mensaje = "Regresaste a la tienda sin completar el pago. No se realizó ningún cargo.";
                $icono = "bi-arrow-left-circle";
            } else {
                $titulo = "PAGO RECHAZADO";
                $mensaje = "Lo sentimos, el pago fue rechazado por el procesador. No se realizó ningún cargo.";
                $icono = "bi-x-octagon-fill";
            }

            $color_texto = "text-danger";
            $color_borde = "border-danger";
            $mostrar_boton_reintentar = true;

            $stmtItems = $pdo->prepare("SELECT producto_id, cantidad FROM detalle_orden WHERE orden_id = ?");
            $stmtItems->execute([$external_ref]);
            foreach ($stmtItems->fetchAll() as $item) {
                $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?")->execute([$item['cantidad'], $item['producto_id']]);
            }
            
            $pdo->prepare("DELETE FROM detalle_orden WHERE orden_id = ?")->execute([$external_ref]);
            $pdo->prepare("DELETE FROM ordenes WHERE id = ?")->execute([$external_ref]);
        }

    } catch (PDOException $e) {
        $mensaje = "Error del sistema: " . $e->getMessage();
    }
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="border <?php echo $color_borde; ?> bg-white p-5 text-center shadow-lg" style="border-width: 3px !important;">
                
                <div class="mb-4">
                    <i class="bi <?php echo $icono; ?> <?php echo $color_texto; ?>" style="font-size: 5rem;"></i>
                </div>
                
                <h1 class="display-5 fw-bold text-uppercase mb-3 <?php echo $color_texto; ?>" style="font-family:'Oswald'">
                    <?php echo $titulo; ?>
                </h1>
                
                <p class="lead text-muted mb-4">
                    <?php echo $mensaje; ?>
                </p>
                
                <?php if ($payment_id): ?>
                    <div class="bg-light p-3 border border-dark mb-4 d-inline-block">
                        <small class="text-uppercase fw-bold text-muted d-block">Folio</small>
                        <span class="font-monospace fs-5"><?php echo htmlspecialchars($payment_id); ?></span>
                    </div>
                <?php endif; ?>

                <hr class="border-secondary my-4">

                <div class="d-grid gap-3">
                    <?php if ($mostrar_boton_reintentar): ?>
                        <a href="checkout.php" class="btn btn-danger btn-lg rounded-0 fw-bold">
                            <i class="bi bi-arrow-repeat"></i> INTENTAR DE NUEVO
                        </a>
                    <?php elseif ($status == 'approved' || $status == 'pending' || $status == 'in_process'): ?>
                        <a href="detalle_pedido.php?id=<?php echo $external_ref; ?>" class="btn btn-dark btn-lg rounded-0 fw-bold">
                            VER MI PEDIDO
                        </a>
                    <?php endif; ?>

                    <a href="tienda.php" class="btn btn-outline-dark rounded-0">
                        VOLVER A LA TIENDA
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>