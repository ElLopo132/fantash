<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

$stmt = $pdo->prepare("SELECT * FROM artistas where activo = 1 ORDER BY nombre ASC");
$stmt->execute();
$artistas = $stmt->fetchAll();
?>

<div class="container mt-5 mb-5">
    <div class="border-bottom border-dark mb-5 pb-2">
        <h1 class="display-4 fw-bold text-uppercase" style="font-family:'Oswald'">Nuestros Artistas</h1>
    </div>

    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
        <?php foreach($artistas as $a): ?>
        <div class="col">
            <div class="card h-100 border border-dark rounded-0 text-center p-3 hover-effect">
                
                <a href="artista.php?id=<?php echo $a['id']; ?>" class="text-decoration-none text-dark">
                    <div class="mx-auto mb-3 position-relative" style="width: 120px; height: 120px;">
                        <img src="<?php echo htmlspecialchars($a['imagen_url'] ?: 'img/no-img.jpg'); ?>" 
                             class="rounded-circle border border-2 border-dark object-fit-cover w-100 h-100" 
                             alt="<?php echo htmlspecialchars($a['nombre']); ?>">
                    </div>
                    
                    <h5 class="fw-bold text-uppercase mb-0"><?php echo htmlspecialchars($a['nombre']); ?></h5>
                </a>

                <a href="artista.php?id=<?php echo $a['id']; ?>" class="btn btn-outline-dark btn-sm rounded-0 mt-3 w-100 fw-bold">
                    VER PERFIL
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if(empty($artistas)): ?>
        <div class="text-center py-5">
            <p class="text-muted">No hay artistas registrados aún.</p>
        </div>
    <?php endif; ?>

</div>

<style>
    .hover-effect { transition: transform 0.2s; }
    .hover-effect:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
</style>

<?php require_once 'includes/footer.php'; ?>