<?php
require_once 'includes/header_admin.php';

$total_productos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$pedidos_pendientes = $pdo->query("SELECT COUNT(*) FROM ordenes WHERE estado = 'Pendiente_Pago' OR estado = 'Procesando'")->fetchColumn();
$usuarios_reg = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'")->fetchColumn();

$total_ventas = $pdo->query("SELECT SUM(total) FROM ordenes WHERE estado IN ('Procesando', 'Enviado', 'Entregado')")->fetchColumn();
?>

<h2 class="mb-4 text-uppercase fw-bold">Dashboard</h2>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card-stat p-4">
            <h6 class="text-muted text-uppercase mb-2">Ventas Totales</h6>
            <h2 class="display-6 fw-bold mb-0">$<?php echo number_format($total_ventas, 2); ?></h2>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card-stat p-4">
            <h6 class="text-muted text-uppercase mb-2">Pedidos Activos</h6>
            <h2 class="display-6 fw-bold mb-0 text-primary"><?php echo $pedidos_pendientes; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat p-4">
            <h6 class="text-muted text-uppercase mb-2">Productos</h6>
            <h2 class="display-6 fw-bold mb-0"><?php echo $total_productos; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-stat p-4">
            <h6 class="text-muted text-uppercase mb-2">Clientes</h6>
            <h2 class="display-6 fw-bold mb-0"><?php echo $usuarios_reg; ?></h2>
        </div>
    </div>
</div>

<div class="card border-dark rounded-0">
    <div class="card-header bg-black text-white rounded-0">
        <h5 class="mb-0 text-uppercase" style="font-family: 'Oswald';">Últimos Pedidos Recibidos</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th># Orden</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ultimas = $pdo->query("
                        SELECT o.*, u.nombre as cliente 
                        FROM ordenes o 
                        JOIN usuarios u ON o.usuario_id = u.id 
                        ORDER BY o.id DESC LIMIT 5
                    ")->fetchAll();

                    foreach($ultimas as $orden):
                    ?>
                    <tr>
                        <td class="fw-bold">#<?php echo $orden['id']; ?></td>
                        <td><?php echo htmlspecialchars($orden['cliente']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($orden['fecha_orden'])); ?></td>
                        <td>
                            <span class="badge bg-secondary rounded-0 fw-normal">
                                <?php echo $orden['estado']; ?>
                            </span>
                        </td>
                        <td class="fw-bold">$<?php echo number_format($orden['total'], 2); ?></td>
                        <td class="text-end">
                            <a href="ordenes.php" class="btn btn-sm btn-outline-dark rounded-0">Ver</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer_admin.php'; ?>