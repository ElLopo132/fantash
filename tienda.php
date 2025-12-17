<?php
require_once 'includes/header.php';

// 1. LÓGICA PHP (INTACTA)
$busqueda = trim($_GET['busqueda'] ?? '');
$cat_id = (int)($_GET['categoria'] ?? 0);
$art_id = (int)($_GET['artista'] ?? 0);
$pagina = (int)($_GET['pagina'] ?? 1);
if ($pagina < 1) $pagina = 1;

$por_pagina = 9;
$offset = ($pagina - 1) * $por_pagina;

$lista_categorias = $pdo->query("SELECT * FROM categorias where activo = 1 ORDER BY nombre")->fetchAll();
$lista_artistas = $pdo->query("SELECT * FROM artistas where activo = 1 ORDER BY nombre")->fetchAll();

$sql_base = "FROM productos p 
             LEFT JOIN artistas a ON p.artista_id = a.id 
             WHERE 1=1 AND p.activo = 1 AND a.activo = 1";

$params = [];

if ($busqueda) {
    $sql_base .= " AND (p.nombre LIKE ? OR a.nombre LIKE ? OR p.descripcion LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
}

if ($cat_id > 0) {
    $sql_base .= " AND p.categoria_id = ?";
    $params[] = $cat_id;
}

if ($art_id > 0) {
    $sql_base .= " AND p.artista_id = ?";
    $params[] = $art_id;
}

$stmtCount = $pdo->prepare("SELECT COUNT(*) $sql_base");
$stmtCount->execute($params);
$total_productos = $stmtCount->fetchColumn();
$total_paginas = ceil($total_productos / $por_pagina);
$sql_final = "SELECT p.*, a.nombre as artista_nombre $sql_base ORDER BY p.stock DESC, p.id DESC LIMIT $por_pagina OFFSET $offset";
$stmt = $pdo->prepare($sql_final);
$stmt->execute($params);
$productos = $stmt->fetchAll();
?>

<style>
    .sold-out-card { opacity: 0.7; }
    .sold-out-card img { filter: grayscale(100%); }
    .sold-out-card .card-body { background-color: #f9f9f9; }
    
    /* Ajuste para que el sticky solo funcione en escritorio */
    @media (min-width: 992px) {
        .sticky-desktop { position: sticky; top: 100px; z-index: 1; }
    }

    /* --- CORRECCIÓN PARA CELULAR --- */
    /* Forzamos que el menú lateral tenga el nivel más alto (z-index) */
    .offcanvas-lg {
        z-index: 9999 !important; /* Un número muy alto para tapar el header */
    }
    
    /* Aseguramos que el fondo oscuro también tape todo */
    .offcanvas-backdrop {
        z-index: 9998 !important;
    }
</style>

<div class="container mb-5">
    
    <div class="border-bottom border-dark mb-4 pb-2 mt-4 d-flex justify-content-between align-items-end">
        <h1 class="display-5 fw-bold mb-0 text-uppercase" style="font-family: 'Oswald';">CATÁLOGO</h1>
        <span class="small text-muted fw-bold"><?php echo $total_productos; ?> RESULTADOS</span>
    </div>

    <div class="row">
        
        <div class="col-lg-3 mb-4">
            
            <button class="btn btn-black w-100 rounded-0 d-lg-none mb-3 py-3 fw-bold border border-dark d-flex justify-content-between align-items-center px-4" 
                    type="button" 
                    data-bs-toggle="offcanvas" 
                    data-bs-target="#filtrosOffcanvas" 
                    style="background: white; color: black;">
                <span><i class="bi bi-sliders me-2"></i> FILTRAR PRODUCTOS</span>
                <i class="bi bi-chevron-right"></i>
            </button>

            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filtrosOffcanvas">
                
                <div class="offcanvas-header border-bottom border-dark bg-light">
                    <h5 class="offcanvas-title fw-bold" style="font-family: 'Oswald';">FILTROS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filtrosOffcanvas"></button>
                </div>

                <div class="offcanvas-body p-0">
                    <div class="border border-dark bg-white p-4 w-100 sticky-desktop">
                        <h5 class="fw-bold mb-3 border-bottom border-dark pb-2 text-uppercase d-none d-lg-block">FILTRAR POR</h5>
                        
                        <form action="tienda.php" method="GET">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">BUSCAR</label>
                                <div class="input-group">
                                    <input type="text" name="busqueda" class="form-control rounded-0 border-dark" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Ej. Vinilo...">
                                    <button class="btn btn-dark rounded-0"><i class="bi bi-search"></i></button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">CATEGORÍA</label>
                                <select name="categoria" class="form-select rounded-0 border-dark">
                                    <option value="0">TODAS</option>
                                    <?php foreach($lista_categorias as $c): ?>
                                        <option value="<?php echo $c['id']; ?>" <?php echo ($cat_id == $c['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($c['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">ARTISTA</label>
                                <select name="artista" class="form-select rounded-0 border-dark">
                                    <option value="0">TODOS</option>
                                    <?php foreach($lista_artistas as $a): ?>
                                        <option value="<?php echo $a['id']; ?>" <?php echo ($art_id == $a['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($a['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark rounded-0 fw-bold">APLICAR FILTROS</button>
                                <?php if($busqueda || $cat_id || $art_id): ?>
                                    <a href="tienda.php" class="btn btn-outline-dark rounded-0 text-uppercase small">Limpiar Todo</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            
            <?php if(empty($productos)): ?>
                <div class="border border-dark bg-light p-5 text-center">
                    <h3 class="text-uppercase fw-bold">No se encontraron productos</h3>
                    <p class="text-muted">Intenta ajustar tus filtros de búsqueda.</p>
                    <a href="tienda.php" class="btn btn-outline-dark rounded-0 mt-2">VER TODO EL CATÁLOGO</a>
                </div>
            <?php else: ?>
                
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php foreach($productos as $prod): 
                        $agotado = ($prod['stock'] <= 0);
                        $clase_extra = $agotado ? 'sold-out-card' : '';
                    ?>
                        <div class="col">
                            <div class="card h-100 border border-dark rounded-0 <?php echo $clase_extra; ?>">
                                
                                <div class="position-relative">
                                    <a href="producto.php?id=<?php echo $prod['id']; ?>">
                                        <img src="<?php echo htmlspecialchars($prod['imagen_url'] ?: 'img/no-img.jpg'); ?>" 
                                             class="card-img-top rounded-0 object-fit-cover" 
                                             style="aspect-ratio: 1/1;" 
                                             alt="<?php echo htmlspecialchars($prod['nombre']); ?>">
                                    </a>
                                    <?php if($agotado): ?>
                                        <span class="position-absolute top-50 start-50 translate-middle badge bg-dark border border-white text-uppercase fs-6 py-2 px-3 rounded-0" style="z-index: 2;">
                                            AGOTADO
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <p class="text-muted small text-uppercase mb-1 text-truncate">
                                        <?php echo htmlspecialchars($prod['artista_nombre'] ?? 'Varios Artistas'); ?>
                                    </p>
                                    
                                    <h5 class="card-title text-uppercase fw-bold fs-6 mb-2">
                                        <a href="producto.php?id=<?php echo $prod['id']; ?>" class="text-dark text-decoration-none">
                                            <?php echo htmlspecialchars($prod['nombre']); ?>
                                        </a>
                                    </h5>
                                    
                                    <div class="mt-auto mb-3">
                                        <span class="fs-5 fw-bold">$<?php echo number_format($prod['precio'], 2); ?></span>
                                    </div>

                                    <form action="gestionar_carrito.php" method="POST">
                                        <input type="hidden" name="accion" value="agregar">
                                        <input type="hidden" name="producto_id" value="<?php echo $prod['id']; ?>">
                                        <input type="hidden" name="pagina_origen" value="tienda.php"> 
                                        <?php if($agotado): ?>
                                            <button type="button" class="btn btn-secondary w-100 rounded-0 disabled" disabled style="cursor: not-allowed;">
                                                SIN STOCK
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-outline-dark w-100 rounded-0 fw-bold btn-add-cart">
                                                AGREGAR
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if($total_paginas > 1): ?>
                    <nav class="mt-5 d-flex justify-content-center">
                        <ul class="pagination">
                            <li class="page-item <?php echo ($pagina <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-0 border-dark text-dark" href="?pagina=<?php echo $pagina-1; ?>&busqueda=<?php echo $busqueda; ?>&categoria=<?php echo $cat_id; ?>&artista=<?php echo $art_id; ?>">
                                    &larr;
                                </a>
                            </li>

                            <?php for($i=1; $i<=$total_paginas; $i++): ?>
                                <li class="page-item <?php echo ($pagina == $i) ? 'active' : ''; ?>">
                                    <a class="page-link rounded-0 border-dark <?php echo ($pagina == $i) ? 'bg-black text-white' : 'text-dark'; ?>" 
                                       href="?pagina=<?php echo $i; ?>&busqueda=<?php echo $busqueda; ?>&categoria=<?php echo $cat_id; ?>&artista=<?php echo $art_id; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?php echo ($pagina >= $total_paginas) ? 'disabled' : ''; ?>">
                                <a class="page-link rounded-0 border-dark text-dark" href="?pagina=<?php echo $pagina+1; ?>&busqueda=<?php echo $busqueda; ?>&categoria=<?php echo $cat_id; ?>&artista=<?php echo $art_id; ?>">
                                    &rarr;
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>