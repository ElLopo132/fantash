<?php
require_once 'includes/header.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['usuario_id'];
$stmt = $pdo->prepare("
    SELECT p.* FROM wishlist w 
    JOIN productos p ON w.producto_id = p.id 
    WHERE w.usuario_id = ? 
    ORDER BY w.fecha_agregado DESC
");
$stmt->execute([$uid]);
$items = $stmt->fetchAll();
?>

<div class="container mt-5 mb-5">
    <div class="border-bottom border-dark mb-4 pb-2 d-flex justify-content-between align-items-end">
        <h1 class="display-5 mb-0">LISTA DE DESEOS</h1>
        <a href="tienda.php" class="text-dark fw-bold small">SEGUIR EXPLORANDO</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="p-5 border border-dark bg-light text-center">
            <h3 class="mb-3 text-uppercase">Tu lista está vacía</h3>
            <p class="text-muted">Guarda aquí lo que quieras comprar después.</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach($items as $prod): ?>
                <div class="col">
                    <div class="card h-100 border-dark rounded-0">
                        <a href="producto.php?id=<?php echo $prod['id']; ?>">
                            <img src="<?php echo htmlspecialchars($prod['imagen_url']); ?>" class="card-img-top rounded-0" alt="Producto">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title text-uppercase fs-6"><?php echo htmlspecialchars($prod['nombre']); ?></h5>
                            <p class="fw-bold">$<?php echo number_format($prod['precio'], 2); ?></p>
                            
                            <div class="d-grid gap-2">
                                <form action="gestionar_carrito.php" method="POST">
                                    <input type="hidden" name="accion" value="agregar">
                                    <input type="hidden" name="producto_id" value="<?php echo $prod['id']; ?>">
                                    <button class="btn btn-dark w-100 rounded-0 btn-sm">AL CARRITO</button>
                                </form>
                                <form action="gestionar_wishlist.php" method="POST">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="producto_id" value="<?php echo $prod['id']; ?>">
                                    <button class="btn btn-outline-danger w-100 rounded-0 btn-sm">ELIMINAR</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>