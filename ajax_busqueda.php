<?php
require_once 'includes/db_connect.php';

$q = trim($_POST['query'] ?? '');

if (strlen($q) < 2) exit;

$stmtProd = $pdo->prepare("SELECT id, nombre, imagen_url, precio, stock FROM productos WHERE nombre LIKE ? and activo = 1 LIMIT 4");
$stmtProd->execute(["%$q%"]);
$productos = $stmtProd->fetchAll();

$stmtArt = $pdo->prepare("SELECT id, nombre, imagen_url FROM artistas WHERE nombre LIKE ? and activo = 1 LIMIT 2");
$stmtArt->execute(["%$q%"]);
$artistas = $stmtArt->fetchAll();

if (empty($productos) && empty($artistas)) {
    echo '<div class="p-3 text-muted small text-center">No se encontraron resultados.</div>';
    exit;
}

if (!empty($artistas)) {
    echo '<div class="bg-light p-2 small fw-bold text-uppercase border-bottom border-dark">Artistas</div>';
    foreach ($artistas as $a) {
        $img = $a['imagen_url'] ?: 'img/no-img.jpg';
        echo '
        <a href="artista.php?id='.$a['id'].'" class="d-flex align-items-center p-2 text-decoration-none text-dark border-bottom border-light hover-bg-grey">
            <img src="'.$img.'" class="rounded-circle border border-dark me-2" style="width:30px; height:30px; object-fit:cover;">
            <span class="text-uppercase small">'.htmlspecialchars($a['nombre']).'</span>
        </a>';
    }
}

if (!empty($productos)) {
    echo '<div class="bg-light p-2 small fw-bold text-uppercase border-bottom border-dark">Productos</div>';
    foreach ($productos as $p) {
        $img = $p['imagen_url'] ?: 'img/no-img.jpg';
        $agotado = ($p['stock'] <= 0) ? '<span class="badge bg-secondary rounded-0 ms-auto" style="font-size:0.5rem">AGOTADO</span>' : '';
        $opacity = ($p['stock'] <= 0) ? 'style="opacity:0.6"' : '';
        
        echo '
        <a href="producto.php?id='.$p['id'].'" class="d-flex align-items-center p-2 text-decoration-none text-dark border-bottom border-light hover-bg-grey" '.$opacity.'>
            <img src="'.$img.'" class="border border-dark me-2" style="width:40px; height:40px; object-fit:cover;">
            <div>
                <div class="small text-uppercase fw-bold" style="font-size:0.8rem">'.htmlspecialchars($p['nombre']).'</div>
                <div class="small text-muted" style="font-size:0.75rem">$'.number_format($p['precio'], 2).'</div>
            </div>
            '.$agotado.'
        </a>';
    }
}
?>