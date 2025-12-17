<?php
require_once 'includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/header.php';

$carrito = $_SESSION['carrito'] ?? [];
$productos_carrito = [];
$total = 0;

if (!empty($carrito)) {
    $ids = implode(',', array_keys($carrito));
    
    $stmt = $pdo->query("SELECT * FROM productos WHERE id IN ($ids)");
    $productos_db = $stmt->fetchAll();
    foreach ($productos_db as $p) {
        $p['cantidad_carrito'] = $carrito[$p['id']];
        $p['subtotal'] = $p['precio'] * $p['cantidad_carrito'];
        $total += $p['subtotal'];
        $productos_carrito[] = $p;
    }
}
?>

<div class="container mt-5 mb-5">
    
    <div class="border-bottom border-dark mb-4 pb-2">
        <h1 class="display-5 fw-bold text-uppercase" style="font-family:'Oswald'">Tu Carrito</h1>
    </div>

    <?php if (empty($productos_carrito)): ?>
        
        <div class="text-center py-5 border border-dark bg-light">
            <h3 class="mb-3 text-uppercase fw-bold">El carrito está vacío</h3>
            <p class="text-muted mb-4">Parece que no has añadido nada todavía.</p>
            <a href="tienda.php" class="btn btn-dark rounded-0 px-5 fw-bold">IR A LA TIENDA</a>
        </div>

    <?php else: ?>

        <div class="row gx-5">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table align-middle border-dark">
                        <thead class="table-light border-dark">
                            <tr class="text-uppercase small fw-bold">
                                <th style="width: 100px;">Producto</th>
                                <th>Descripción</th>
                                <th style="width: 120px;">Cantidad</th>
                                <th class="text-end">Total</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos_carrito as $item): ?>
                            <tr>
                                <td>
                                    <a href="producto.php?id=<?php echo $item['id']; ?>">
                                        <img src="<?php echo htmlspecialchars($item['imagen_url'] ?? 'https://via.placeholder.com/100'); ?>" 
                                             class="img-fluid border border-dark" 
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    </a>
                                </td>
                                
                                <td>
                                    <a href="producto.php?id=<?php echo $item['id']; ?>" class="text-dark text-decoration-none fw-bold text-uppercase">
                                        <?php echo htmlspecialchars($item['nombre']); ?>
                                    </a>
                                    <br>
                                    <span class="small text-muted">$<?php echo number_format($item['precio'], 2); ?> c/u</span>
                                </td>

                                <td>
                                    <form action="gestionar_carrito.php" method="POST">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="producto_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" name="cantidad" value="<?php echo $item['cantidad_carrito']; ?>" 
                                               min="1" max="<?php echo $item['stock']; ?>" 
                                               class="form-control form-control-sm text-center border-dark rounded-0"
                                               onchange="this.form.submit()">
                                    </form>
                                </td>

                                <td class="text-end fw-bold">
                                    $<?php echo number_format($item['subtotal'], 2); ?>
                                </td>

                                <td class="text-end">
                                    <form action="gestionar_carrito.php" method="POST">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="producto_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <a href="tienda.php" class="text-dark text-uppercase small fw-bold mt-3 d-inline-block">
                    &larr; Continuar comprando
                </a>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="sticky-top" style="top: 100px;">
                    <div class="border border-dark p-4 bg-light">
                        <h4 class="text-uppercase mb-4 border-bottom border-dark pb-2 fw-bold">Resumen</h4>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span>Envío</span>
                            <span class="text-muted small">Calculado al pagar</span>
                        </div>

                        <div class="d-flex justify-content-between border-top border-dark pt-3 mb-4">
                            <span class="h4 mb-0 fw-bold text-uppercase" style="font-family:'Oswald'">TOTAL</span>
                            <span class="h4 mb-0 fw-bold">$<?php echo number_format($total, 2); ?></span>
                        </div>

                        <a href="checkout.php" class="btn btn-dark w-100 rounded-0 btn-lg fw-bold">PAGAR AHORA</a>
                        
                        <div class="mt-4 pt-3 border-top border-secondary">
                            <small class="text-muted d-block mb-1"><i class="bi bi-shield-lock"></i> Pago Seguro</small>
                            <small class="text-muted d-block"><i class="bi bi-truck"></i> Envíos a todo el país</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>