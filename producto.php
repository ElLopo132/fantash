<?php
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$producto = null;
$en_wishlist = false;

try {
    $stmt = $pdo->prepare("
        SELECT p.*, a.nombre as artista_nombre, c.nombre as categoria_nombre 
        FROM productos p
        LEFT JOIN artistas a ON p.artista_id = a.id
        JOIN categorias c ON p.categoria_id = c.id
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        echo "<script>window.location.href='tienda.php';</script>";
        exit;
    }

    $imagenes = [];
    
    if (!empty($producto['imagen_url'])) {
        $imagenes[] = $producto['imagen_url'];
    }
    
    $stmtImg = $pdo->prepare("SELECT imagen_url FROM imagenes_producto WHERE producto_id = ?");
    $stmtImg->execute([$id]);
    while ($row = $stmtImg->fetch()) {
        $imagenes[] = $row['imagen_url'];
    }
    
    if (empty($imagenes)) {
        $imagenes[] = 'https://via.placeholder.com/600';
    }

    if (isset($_SESSION['usuario_id'])) {
        $stmtW = $pdo->prepare("SELECT id FROM wishlist WHERE usuario_id = ? AND producto_id = ?");
        $stmtW->execute([$_SESSION['usuario_id'], $id]);
        if ($stmtW->fetch()) {
            $en_wishlist = true;
        }
    }

    $stmtRev = $pdo->prepare("
        SELECT r.*, u.nombre as usuario_nombre 
        FROM resenas r 
        JOIN usuarios u ON r.usuario_id = u.id 
        WHERE r.producto_id = ? 
        ORDER BY r.fecha DESC
    ");
    $stmtRev->execute([$id]);
    $reseñas = $stmtRev->fetchAll();

    $promedio = 0;
    $total_reseñas = count($reseñas);
    if ($total_reseñas > 0) {
        $suma = 0;
        foreach($reseñas as $r) $suma += $r['calificacion'];
        $promedio = round($suma / $total_reseñas, 1);
    }

} catch (PDOException $e) { 
}
?>

<div class="container mt-5 mb-5">
    
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small text-uppercase">
            <li class="breadcrumb-item"><a href="index.php" class="text-dark">Inicio</a></li>
            <li class="breadcrumb-item"><a href="tienda.php" class="text-dark">Tienda</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($producto['nombre']); ?></li>
        </ol>
    </nav>

    <div class="row gx-5"> 
        
        <div class="col-lg-7 mb-5">
            <div class="border border-dark bg-white p-2 position-sticky" style="top: 100px;">
                
                <div id="productCarousel" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        <?php foreach($imagenes as $index => $img): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <img src="<?php echo htmlspecialchars($img); ?>" 
                                     class="d-block w-100 object-fit-cover" 
                                     style="aspect-ratio: 1/1; cursor: zoom-in;" 
                                     alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if(count($imagenes) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-black bg-opacity-50 p-3" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-black bg-opacity-50 p-3" aria-hidden="true"></span>
                        </button>
                    <?php endif; ?>
                </div>

                <?php if(count($imagenes) > 1): ?>
                <div class="d-flex gap-2 mt-2 overflow-auto pb-2">
                    <?php foreach($imagenes as $index => $img): ?>
                        <img src="<?php echo htmlspecialchars($img); ?>" 
                             class="border border-secondary cursor-pointer opacity-hover" 
                             style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                             onclick="irAFoto(<?php echo $index; ?>)">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <div class="col-lg-5">
            <div class="sticky-top" style="top: 100px;">
                
                <h5 class="text-muted text-uppercase mb-1">
                    <?php echo htmlspecialchars($producto['artista_nombre'] ?? 'Varios Artistas'); ?>
                </h5>
                <h1 class="display-4 fw-bold mb-2" style="font-family: 'Oswald';">
                    <?php echo htmlspecialchars($producto['nombre']); ?>
                </h1>

                <div class="mb-3 d-flex align-items-center">
                    <div class="text-warning me-2">
                        <?php
                        for($i=1; $i<=5; $i++) {
                            if($i <= $promedio) echo '<i class="bi bi-star-fill"></i>';
                            elseif($i - 0.5 <= $promedio) echo '<i class="bi bi-star-half"></i>';
                            else echo '<i class="bi bi-star"></i>';
                        }
                        ?>
                    </div>
                    <span class="small text-muted fw-bold">(<?php echo $total_reseñas; ?> Opiniones)</span>
                </div>
                
                <div class="d-flex align-items-center mb-4 border-bottom border-dark pb-3">
                    <span class="display-6 fw-bold">$<?php echo number_format($producto['precio'], 2); ?></span>
                    <?php if($producto['stock'] > 0): ?>
                        <span class="badge bg-success ms-3 rounded-0">EN STOCK</span>
                    <?php else: ?>
                        <span class="badge bg-secondary ms-3 rounded-0">AGOTADO</span>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <p class="lead" style="font-size: 1rem;">
                        <?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?>
                    </p>
                    <ul class="list-unstyled text-muted small mt-3">
                        <li>• Categoría: <?php echo htmlspecialchars($producto['categoria_nombre']); ?></li>
                        <li>• Envío Inmediato a todo México</li>
                        <li>• Garantía de Devolución</li>
                    </ul>
                </div>

                <form action="gestionar_carrito.php" method="POST" class="mb-3">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                    <input type="hidden" name="pagina_origen" value="producto.php?id=<?php echo $producto['id']; ?>">

                    <div class="row g-2">
                        <div class="col-3">
                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>" class="form-control h-100 text-center rounded-0 border-dark">
                        </div>
                        <div class="col-9">
                            <button type="submit" class="btn btn-dark w-100 h-100 rounded-0 fs-5" <?php echo ($producto['stock'] <= 0) ? 'disabled' : ''; ?>>
                                <?php echo ($producto['stock'] <= 0) ? 'AGOTADO' : 'AGREGAR AL CARRITO'; ?>
                            </button>
                        </div>
                    </div>
                </form>

                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <?php if ($en_wishlist): ?>
                        <form action="gestionar_wishlist.php" method="POST">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                            <button type="submit" class="btn btn-dark w-100 rounded-0">
                                <i class="bi bi-heart-fill text-danger"></i> GUARDADO EN FAVORITOS
                            </button>
                        </form>
                    <?php else: ?>
                        <form action="gestionar_wishlist.php" method="POST">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                            <button type="submit" class="btn btn-outline-dark w-100 rounded-0">
                                <i class="bi bi-heart"></i> AGREGAR A FAVORITOS
                            </button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-dark w-100 rounded-0">
                        <i class="bi bi-heart"></i> INICIA SESIÓN PARA GUARDAR
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="row mt-5 border-top border-dark pt-5">
        <div class="col-lg-7">
            <h3 class="text-uppercase fw-bold mb-4" style="font-family:'Oswald'">Opiniones de Clientes</h3>
            
            <?php if(empty($reseñas)): ?>
                <div class="p-4 bg-light border border-dark text-center">
                    <p class="text-muted mb-0">No hay reseñas aún para este producto.</p>
                </div>
            <?php else: ?>
                <?php foreach($reseñas as $r): ?>
                    <div class="mb-4 pb-3 border-bottom border-secondary">
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <strong class="text-uppercase me-2"><?php echo htmlspecialchars($r['usuario_nombre']); ?></strong>
                                <span class="badge bg-light text-dark border border-dark rounded-0">COMPRADOR VERIFICADO</span>
                            </div>
                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($r['fecha'])); ?></small>
                        </div>
                        <div class="text-warning mb-2" style="font-size: 0.9rem;">
                            <?php for($j=0; $j<$r['calificacion']; $j++) echo '<i class="bi bi-star-fill"></i> '; ?>
                        </div>
                        <p class="mb-0 text-secondary"><?php echo nl2br(htmlspecialchars($r['comentario'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-5 mt-4 mt-lg-0">
            <div class="bg-black text-white p-4 sticky-top" style="top: 100px;">
                <h4 class="text-uppercase fw-bold mb-3">Escribir una reseña</h4>
                
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <form action="guardar_resena.php" method="POST">
                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="small fw-bold mb-1 text-white-50">CALIFICACIÓN</label>
                            <select name="calificacion" class="form-select rounded-0 text-dark border-0 fw-bold">
                                <option value="5">★★★★★ - Excelente</option>
                                <option value="4">★★★★☆ - Muy bueno</option>
                                <option value="3">★★★☆☆ - Regular</option>
                                <option value="2">★★☆☆☆ - Malo</option>
                                <option value="1">★☆☆☆☆ - Pésimo</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="small fw-bold mb-1 text-white-50">TU OPINIÓN</label>
                            <textarea name="comentario" class="form-control rounded-0 border-0" rows="3" required placeholder="Cuéntanos qué te pareció el producto..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-light rounded-0 w-100 fw-bold">PUBLICAR OPINIÓN</button>
                    </form>
                <?php else: ?>
                    <p class="text-white-50 small mb-3">Debes iniciar sesión para dejar un comentario y calificar el producto.</p>
                    <a href="login.php" class="btn btn-outline-light rounded-0 w-100">INICIAR SESIÓN</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script>
    function irAFoto(index) {
        var myCarousel = document.getElementById('productCarousel');
        var carousel = new bootstrap.Carousel(myCarousel);
        carousel.to(index);
    }
</script>

<style>
    .opacity-hover { opacity: 0.6; transition: opacity 0.2s; }
    .opacity-hover:hover { opacity: 1; border-color: black !important; }
</style>

<?php require_once 'includes/footer.php'; ?>