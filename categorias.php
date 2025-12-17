<?php require_once 'includes/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="border-bottom border-dark mb-5 pb-2">
        <h1 class="display-4 fw-bold text-uppercase">Explorar Categorías</h1>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php
        $cats = $pdo->query("SELECT * FROM categorias where activo=1")->fetchAll();
        foreach($cats as $c):
        ?>
        <div class="col">
            <div class="card h-100 border border-dark rounded-0 bg-white">
                <a href="tienda.php?categoria=<?php echo $c['id']; ?>" class="position-relative d-block overflow-hidden group">
                    <div class="ratio ratio-4x3">
                        <img src="<?php echo htmlspecialchars($c['imagen_url'] ?: 'img/no-img.jpg'); ?>" class="object-fit-cover w-100 h-100 transition-transform hover-scale">
                    </div>
                    <div class="card-img-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-50 hover-bg-opacity-75 transition">
                        <h2 class="text-white fw-bold text-uppercase border-bottom border-2 border-white pb-1"><?php echo htmlspecialchars($c['nombre']); ?></h2>
                    </div>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .hover-scale:hover { transform: scale(1.05); transition: transform 0.5s ease; }
</style>

<?php require_once 'includes/footer.php'; ?>