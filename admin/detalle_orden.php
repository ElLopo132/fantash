<?php
require_once 'includes/header_admin.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT o.*, u.nombre as cliente, u.email,
           d.calle, d.ciudad, d.estado as dir_estado, d.codigo_postal, d.pais
    FROM ordenes o
    JOIN usuarios u ON o.usuario_id = u.id
    JOIN direcciones d ON o.direccion_id = d.id
    WHERE o.id = ?
");
$stmt->execute([$id]);
$orden = $stmt->fetch();

if(!$orden) die("Orden no encontrada");

$stmtD = $pdo->prepare("
    SELECT do.*, p.nombre 
    FROM detalle_orden do 
    JOIN productos p ON do.producto_id = p.id 
    WHERE do.orden_id = ?
");
$stmtD->execute([$id]);
$items = $stmtD->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-dark pb-2">
    <h2 class="text-uppercase fw-bold">Orden #<?php echo $id; ?></h2>
    <a href="ordenes.php" class="btn btn-outline-dark rounded-0">VOLVER</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="border border-dark p-4 bg-white mb-4">
            <h5 class="text-uppercase fw-bold mb-3 border-bottom border-dark pb-2">Cliente</h5>
            <p class="mb-1"><strong>Nombre:</strong> <?php echo htmlspecialchars($orden['cliente']); ?></p>
            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($orden['email']); ?></p>
            <p class="mb-0"><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($orden['fecha_orden'])); ?></p>
        </div>

        <div class="border border-dark p-4 bg-white">
            <h5 class="text-uppercase fw-bold mb-3 border-bottom border-dark pb-2">Dirección de Envío</h5>
            <p class="mb-1 text-uppercase"><?php echo htmlspecialchars($orden['calle']); ?></p>
            <p class="mb-1 text-uppercase">
                <?php echo htmlspecialchars($orden['ciudad'] . ', ' . $orden['dir_estado']); ?>
            </p>
            <p class="mb-0">CP: <?php echo htmlspecialchars($orden['codigo_postal']); ?> - <?php echo htmlspecialchars($orden['pais']); ?></p>
        </div>
    </div>

    <div class="col-md-8">
        <div class="border border-dark bg-white">
            <table class="table align-middle mb-0">
                <thead class="bg-light border-bottom border-dark">
                    <tr>
                        <th>PRODUCTO</th>
                        <th class="text-center">CANTIDAD</th>
                        <th class="text-end">PRECIO UNIT.</th>
                        <th class="text-end">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $i): ?>
                    <tr>
                        <td class="fw-bold"><?php echo htmlspecialchars($i['nombre']); ?></td>
                        <td class="text-center"><?php echo $i['cantidad']; ?></td>
                        <td class="text-end">$<?php echo number_format($i['precio_unitario'], 2); ?></td>
                        <td class="text-end fw-bold">$<?php echo number_format($i['cantidad'] * $i['precio_unitario'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-black text-white">
                    <tr>
                        <td colspan="3" class="text-end fw-bold fs-5">TOTAL PAGADO:</td>
                        <td class="text-end fw-bold fs-5">$<?php echo number_format($orden['total'], 2); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="mt-4 p-3 bg-light border border-dark">
            <strong>Estado Interno:</strong> <span class="badge bg-dark rounded-0"><?php echo $orden['estado']; ?></span>
            <span class="mx-2">|</span>
            <strong>Ref. MercadoPago:</strong> <?php echo $orden['mp_payment_id'] ?? 'N/A'; ?>
            <span class="mx-2">|</span>
            <strong>Estado MP:</strong> <?php echo $orden['mp_status'] ?? 'N/A'; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer_admin.php'; ?>