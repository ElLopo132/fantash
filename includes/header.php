<?php require_once 'db_connect.php'; ?>
<?php require_once 'recuperar_abandono.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FANSTASH | Official Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" href="img/Logo.png">
    <style>
        #search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 2px solid black;
            border-top: none;
            z-index: 1000;
            display: none;
            max-height: 400px;
            overflow-y: auto;
        }
        .hover-bg-grey:hover { background-color: #f4f4f4; }
        .dropdown-menu-custom {
            border: 2px solid black;
            border-radius: 0;
            margin-top: 0;
        }
        @media (max-width: 991px) {
            .icons-container {
                justify-content: space-around;
                width: 100%;
                margin-top: 15px;
                border-top: 1px solid #eee;
                padding-top: 15px;
            }
            .search-container {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="promo-bar">ENVÍOS GRATIS > $999 • NUEVA COLECCIÓN 2025</div>

<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom border-dark border-2" style="z-index: 1050;">
  <div class="container">
    <a class="navbar-brand bg-black text-white px-3 py-1 fw-bold fs-3" href="index.php" style="font-family:'Oswald'">FANSTASH</a>
    
    <button class="navbar-toggler rounded-0 border-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      
      <ul class="navbar-nav mx-auto align-items-lg-center mt-3 mt-lg-0">
        <li class="nav-item">
            <a class="nav-link text-uppercase fw-bold text-dark" href="index.php">Inicio</a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase fw-bold text-dark" href="#" role="button" data-bs-toggle="dropdown">
                CATEGORÍAS
            </a>
            <ul class="dropdown-menu dropdown-menu-custom">
                <?php
                $catsMenu = $pdo->query("SELECT * FROM categorias LIMIT 5")->fetchAll();
                foreach($catsMenu as $c):
                ?>
                    <li><a class="dropdown-item text-uppercase" href="tienda.php?categoria=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nombre']); ?></a></li>
                <?php endforeach; ?>
                <li><hr class="dropdown-divider border-dark"></li>
                <li><a class="dropdown-item fw-bold text-uppercase" href="categorias.php">VER TODAS +</a></li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link text-uppercase fw-bold text-dark" href="artistas.php">ARTISTAS</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-uppercase fw-bold text-dark" href="tienda.php">TIENDA</a>
        </li>
        <?php if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin'): ?>
            <li class="nav-item d-lg-none">
                <a class="nav-link fw-bold text-danger" href="admin/index.php">IR AL ADMIN</a>
            </li>
        <?php endif; ?>
      </ul>

      <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-3 mt-3 mt-lg-0">
        
        <div class="position-relative search-container" style="min-width: 250px;">
            <div class="input-group">
                <input type="text" id="main-search" class="form-control rounded-0 border-dark" placeholder="BUSCAR..." autocomplete="off">
                <button class="btn btn-dark rounded-0"><i class="bi bi-search"></i></button>
            </div>
            <div id="search-results"></div>
        </div>

        <div class="d-flex align-items-center gap-3 icons-container">
            
            <?php if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin'): ?>
                <a href="admin/index.php" class="text-danger fs-5 d-none d-lg-block" title="Panel Admin">
                    <i class="bi bi-speedometer2"></i>
                </a>
            <?php endif; ?>

            <?php if (isset($_SESSION['usuario_id'])): ?>
                <a href="wishlist.php" class="text-dark fs-5 position-relative">
                    <i class="bi bi-heart"></i>
                </a>
                
                <a href="carrito.php" class="text-dark fs-5 position-relative">
                    <i class="bi bi-bag"></i>
                    <?php if(isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-0 bg-black text-white" style="font-size: 0.6rem;">
                            <?php echo array_sum($_SESSION['carrito']); ?>
                        </span>
                    <?php endif; ?>
                </a>
                
                <div class="dropdown">
                    <a class="text-dark fs-5" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                        <li class="px-3 py-1 small text-muted text-uppercase"><?php echo $_SESSION['usuario_nombre']; ?></li>
                        <li><hr class="dropdown-divider m-0"></li>
                        <li><a class="dropdown-item" href="perfil.php">MI CUENTA</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">SALIR</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-dark rounded-0 btn-sm w-100 w-lg-auto">LOGIN</a>
            <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</nav>

<script>
document.getElementById('main-search').addEventListener('input', function() {
    let query = this.value;
    let resultBox = document.getElementById('search-results');
    
    if (query.length < 2) {
        resultBox.style.display = 'none';
        return;
    }

    let formData = new FormData();
    formData.append('query', query);

    fetch('ajax_busqueda.php', { method: 'POST', body: formData })
    .then(response => response.text())
    .then(data => {
        resultBox.innerHTML = data;
        resultBox.style.display = 'block';
    });
});

document.addEventListener('click', function(e) {
    if (!document.getElementById('main-search').contains(e.target)) {
        document.getElementById('search-results').style.display = 'none';
    }
});
</script>