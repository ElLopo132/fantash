<?php require_once 'includes/header.php'; ?>

<style>
    .swiper-button-next, .swiper-button-prev { color: #000 !important; font-weight: 900; transform: scale(0.7); }
    .swiper-slide { height: auto; }
    .cat-card { overflow: hidden; position: relative; }
    .cat-card img { transition: transform 0.6s ease; filter: grayscale(100%); }
    .cat-card:hover img { transform: scale(1.1); filter: grayscale(0%); }
    .cat-overlay { background: rgba(0,0,0,0.4); transition: background 0.3s; }
    .cat-card:hover .cat-overlay { background: rgba(0,0,0,0.2); }
    .marquee-strip { overflow: hidden; white-space: nowrap; background: #000; color: #fff; padding: 15px 0; border-top: 2px solid #000; border-bottom: 2px solid #000; }
    .marquee-content { display: inline-block; animation: scroll 20s linear infinite; font-family: 'Oswald', sans-serif; font-size: 1.5rem; letter-spacing: 2px; text-transform: uppercase; }
    @keyframes scroll { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
</style>

<div class="container-fluid px-0 mb-5">
    <div class="row g-0 border-bottom border-dark border-2" style="min-height: 400px; height: auto;">
        
        <div class="col-lg-6 bg-black text-white d-flex align-items-center justify-content-center p-4"> <div class="text-center text-lg-start" style="max-width: 500px;">
                <span class="badge bg-white text-black rounded-0 mb-2 px-3 py-2 text-uppercase ls-2">New Collection 2025</span>
                <h1 class="display-2 fw-bold mb-3 lh-1" style="font-family:'Oswald'">SOUND<br>VISUALS<br>CULTURE</h1>
                <p class="lead mb-4 text-white-50 fs-6" style="font-family: 'Inter'">La tienda definitiva para coleccionistas.</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="tienda.php" class="btn btn-light rounded-0 px-4 fw-bold border-0">VER TIENDA</a>
                    <a href="artistas.php" class="btn btn-outline-light rounded-0 px-4 fw-bold">ARTISTAS</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6 position-relative" style="min-height: 400px;">
            <img src="https://images.unsplash.com/photo-1485278537138-4e8911a13c02?q=80&w=1000&auto=format&fit=crop" 
                 class="w-100 h-100 position-absolute top-0 start-0 object-fit-cover" 
                 alt="Hero">
        </div>
    </div>
</div>

<div class="marquee-strip mb-5">
    <div class="marquee-content">
        ENVÍOS A TODO EL PAÍS  ✦  PAGOS SEGUROS  ✦  VINILOS IMPORTADOS  ✦  OFFICIAL MERCHANDISE  ✦  FANSTASH EXCLUSIVE  ✦  ENVÍOS A TODO EL PAÍS  ✦  PAGOS SEGUROS  ✦  VINILOS IMPORTADOS  ✦  OFFICIAL MERCHANDISE  ✦  FANSTASH EXCLUSIVE  ✦
    </div>
</div>

<div class="container mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="display-6 fw-bold mb-0 text-uppercase" style="font-family:'Oswald'">ÚLTIMOS DROPS</h2>
        <a href="tienda.php" class="btn btn-outline-dark rounded-0 btn-sm fw-bold">VER TODO</a>
    </div>

    <div class="swiper mySwiperNew mb-5 pb-5 border-bottom border-dark">
        <div class="swiper-wrapper">
            <?php
            $stmtNew = $pdo->query("SELECT * FROM productos WHERE stock > 0 AND activo = 1 ORDER BY fecha_creacion DESC LIMIT 10");
            $nuevos = $stmtNew->fetchAll();
            foreach($nuevos as $p): ?>
                <div class="swiper-slide">
                    <div class="card border border-dark rounded-0 h-100">
                        <a href="producto.php?id=<?php echo $p['id']; ?>" class="position-relative d-block overflow-hidden">
                            <img src="<?php echo htmlspecialchars($p['imagen_url'] ?: 'img/no-img.jpg'); ?>" class="card-img-top rounded-0 object-fit-cover" style="aspect-ratio: 1/1; width: 100%;">
                        </a>
                        <div class="card-body d-flex flex-column text-center p-3">
                            <h5 class="card-title text-uppercase fs-6 fw-bold text-truncate mb-1">
                                <a href="producto.php?id=<?php echo $p['id']; ?>" class="text-dark text-decoration-none"><?php echo htmlspecialchars($p['nombre']); ?></a>
                            </h5>
                            <p class="card-text fw-bold fs-5 mb-3">$<?php echo number_format($p['precio'], 2); ?></p>
                            <form action="gestionar_carrito.php" method="POST" class="mt-auto w-100">
                                <input type="hidden" name="accion" value="agregar">
                                <input type="hidden" name="producto_id" value="<?php echo $p['id']; ?>">
                                <input type="hidden" name="pagina_origen" value="index.php">
                                <button class="btn btn-dark w-100 rounded-0 btn-sm fw-bold">AGREGAR</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <div class="row g-4 mb-5 pb-5 border-bottom border-dark">
        <div class="col-12 text-center mb-2">
            <h2 class="display-5 fw-bold text-uppercase" style="font-family:'Oswald'">EXPLORA POR FORMATO</h2>
        </div>
        
        <div class="col-md-4">
            <a href="tienda.php?categoria=1" class="card border-0 rounded-0 text-white cat-card h-100">
                <img src="https://images.unsplash.com/photo-1603048588665-791ca8aea617?q=80&w=600" class="card-img object-fit-cover" style="height: 400px;" alt="Vinilos">
                <div class="card-img-overlay cat-overlay d-flex align-items-center justify-content-center">
                    <h2 class="display-6 fw-bold border-bottom border-2 border-white pb-1">VINILOS</h2>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="tienda.php?categoria=2" class="card border-0 rounded-0 text-white cat-card h-100">
                <img src="https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?q=80&w=600" class="card-img object-fit-cover" style="height: 400px;" alt="CDs">
                <div class="card-img-overlay cat-overlay d-flex align-items-center justify-content-center">
                    <h2 class="display-6 fw-bold border-bottom border-2 border-white pb-1">CDs & TAPES</h2>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="tienda.php?categoria=3" class="card border-0 rounded-0 text-white cat-card h-100">
                <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=600" class="card-img object-fit-cover" style="height: 400px;" alt="Merch">
                <div class="card-img-overlay cat-overlay d-flex align-items-center justify-content-center">
                    <h2 class="display-6 fw-bold border-bottom border-2 border-white pb-1">APPAREL</h2>
                </div>
            </a>
        </div>
    </div>

    <div class="mb-5 pb-5 border-bottom border-dark">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="display-6 fw-bold mb-0 text-uppercase" style="font-family:'Oswald'">ARTISTAS DESTACADOS</h2>
            <a href="artistas.php" class="btn btn-outline-dark rounded-0 btn-sm fw-bold">VER TODOS</a>
        </div>

        <div class="swiper mySwiperArtists">
            <div class="swiper-wrapper py-3">
                <?php
                $stmtArt = $pdo->query("SELECT * FROM artistas where activo = 1 LIMIT 10");
                while ($a = $stmtArt->fetch()): ?>
                <div class="swiper-slide text-center">
                    <a href="artista.php?id=<?php echo $a['id']; ?>" class="text-decoration-none text-dark group">
                        <div class="rounded-circle border border-2 border-dark overflow-hidden mx-auto mb-3 position-relative" style="width: 180px; height: 180px;">
                            <img src="<?php echo htmlspecialchars($a['imagen_url'] ?: 'img/no-img.jpg'); ?>" class="w-100 h-100 object-fit-cover transition-transform" style="transition: transform 0.5s;">
                        </div>
                        <h5 class="fw-bold text-uppercase fs-6"><?php echo htmlspecialchars($a['nombre']); ?></h5>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="swiper-pagination position-relative mt-3"></div>
        </div>
    </div>

    <div class="bg-black text-white p-5 text-center position-relative overflow-hidden mb-5">
        <div class="position-absolute top-50 start-50 translate-middle opacity-25 text-white-50" style="font-size: 10rem; font-family:'Oswald'; font-weight:900; z-index:0; line-height:0.8; white-space:nowrap;">
            JOIN THE CULT
        </div>
        <div class="position-relative" style="z-index: 1;">
            <h2 class="display-4 fw-bold mb-3" style="font-family:'Oswald'">ÚNETE A FANSTASH</h2>
            <p class="lead mb-4 text-white-50">Recibe noticias sobre drops exclusivos y descuentos antes que nadie.</p>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                
                <form action="enviar.php" method="POST" class="d-flex">
                    
                    <input type="email" name="correo_newsletter" class="form-control rounded-0 border-0 p-3" placeholder="TU CORREO ELECTRÓNICO..." required>
                    
                    <input type="hidden" name="tipo_formulario" value="newsletter">
                    
                    <button type="submit" class="btn btn-light rounded-0 fw-bold px-4">SUSCRIBIRSE</button>
                </form>
                
            </div>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    const configProducts = {
        slidesPerView: 2,
        spaceBetween: 15,
        loop: true,
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        breakpoints: {
            768: { slidesPerView: 3, spaceBetween: 20 },
            1024: { slidesPerView: 4, spaceBetween: 25 },
            1400: { slidesPerView: 5, spaceBetween: 30 },
        },
        autoplay: { delay: 4000, disableOnInteraction: false }
    };

    const configArtists = {
        slidesPerView: 2,
        spaceBetween: 20,
        loop: true,
        pagination: { el: ".swiper-pagination", clickable: true },
        breakpoints: {
            576: { slidesPerView: 3 },
            768: { slidesPerView: 4 },
            1200: { slidesPerView: 6 },
        }
    };

    new Swiper(".mySwiperNew", configProducts);
    new Swiper(".mySwiperPop", configProducts);
    new Swiper(".mySwiperArtists", configArtists);
</script>

<?php require_once 'includes/footer.php'; ?>