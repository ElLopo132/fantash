<?php
require_once 'includes/header.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM artistas WHERE id = ?");
$stmt->execute([$id]);
$artista = $stmt->fetch();

if (!$artista) {
    echo "<div class='container mt-5'>Artista no encontrado.</div>";
    require_once 'includes/footer.php';
    exit;
}

$stmtP = $pdo->prepare("SELECT * FROM productos WHERE artista_id = ? and activo = 1 ORDER BY stock DESC");
$stmtP->execute([$id]);
$productos = $stmtP->fetchAll();
?>

<div class="container mt-5 mb-5">
    <div class="row gx-5">
        
        <div class="col-lg-4 mb-5 mb-lg-0">
            <div class="border border-dark p-4 bg-light sticky-top" style="top: 100px; z-index: 1;">
                
                <div class="text-center mb-4">
                    <img src="<?php echo htmlspecialchars($artista['imagen_url'] ?: 'img/no-img.jpg'); ?>" 
                         class="rounded-circle border border-2 border-dark object-fit-cover" 
                         style="width: 150px; height: 150px;" 
                         alt="<?php echo htmlspecialchars($artista['nombre']); ?>">
                </div>

                <h1 class="display-5 fw-bold mb-3 text-center" style="font-family: 'Oswald';">
                    <?php echo htmlspecialchars($artista['nombre']); ?>
                </h1>
                <hr class="border-dark opacity-100">
                
                <p class="small fw-bold text-muted text-uppercase mb-2">Biografía</p>
                <div class="small mb-4" style="text-align: justify; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($artista['bio'])); ?>
                </div>

                <p class="small fw-bold text-muted text-uppercase mb-2 text-center border-top border-dark pt-3">Sígueme en</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    
                    <?php if ($artista['website']): ?>
                        <a href="<?php echo $artista['website']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="Sitio Web">
                            <i class="bi bi-globe"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['instagram']): ?>
                        <a href="<?php echo $artista['instagram']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="Instagram">
                            <i class="bi bi-instagram" style="color: #E1306C;"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['facebook']): ?>
                        <a href="<?php echo $artista['facebook']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="Facebook">
                            <i class="bi bi-facebook" style="color: #1877F2;"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['twitter']): ?>
                        <a href="<?php echo $artista['twitter']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="X / Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['tiktok']): ?>
                        <a href="<?php echo $artista['tiktok']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['youtube']): ?>
                        <a href="<?php echo $artista['youtube']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="YouTube">
                            <i class="bi bi-youtube" style="color: #FF0000;"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['spotify']): ?>
                        <a href="<?php echo $artista['spotify']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="Spotify">
                            <i class="bi bi-spotify" style="color: #1DB954;"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($artista['apple_music']): ?>
                        <a href="<?php echo $artista['apple_music']; ?>" target="_blank" class="btn btn-outline-dark rounded-0 border-2 px-3" title="Apple Music">
                            <i class="bi bi-apple" style="color: #FA243C;"></i>
                        </a>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <h4 class="mb-4 border-bottom border-dark pb-2 text-uppercase fw-bold" style="font-family: 'Oswald';">Discografía y Merch Oficial</h4>
            
            <?php if(empty($productos)): ?>
                <div class="p-4 border border-dark bg-light text-center">
                    No hay productos disponibles de este artista por el momento.
                </div>
            <?php else: ?>
                <div class="row row-cols-2 row-cols-md-3 g-3">
                    <?php foreach($productos as $prod): 
                        $agotado = ($prod['stock'] <= 0);
                    ?>
                        <div class="col">
                            <div class="card h-100 border border-dark rounded-0 <?php echo $agotado ? 'opacity-50' : ''; ?>">
                                <div class="position-relative">
                                    <a href="producto.php?id=<?php echo $prod['id']; ?>">
                                        <img src="<?php echo htmlspecialchars($prod['imagen_url'] ?: 'img/no-img.jpg'); ?>" 
                                             class="card-img-top rounded-0 object-fit-cover <?php echo $agotado ? 'grayscale' : ''; ?>" 
                                             style="aspect-ratio: 1/1;"
                                             alt="Cover">
                                    </a>
                                    <?php if($agotado): ?>
                                        <span class="position-absolute top-50 start-50 translate-middle badge bg-dark border border-white rounded-0">AGOTADO</span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body p-3 text-center">
                                    <h6 class="card-title text-uppercase fw-bold text-truncate mb-2">
                                        <a href="producto.php?id=<?php echo $prod['id']; ?>" class="text-dark text-decoration-none">
                                            <?php echo htmlspecialchars($prod['nombre']); ?>
                                        </a>
                                    </h6>
                                    <p class="fw-bold mb-0">$<?php echo number_format($prod['precio'], 2); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .grayscale { filter: grayscale(100%); }
</style>

<?php require_once 'includes/footer.php'; ?>