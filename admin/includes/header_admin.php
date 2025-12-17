<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND activo = 1");
$stmt->execute([$_SESSION['usuario_id']]);
$user_actual = $stmt->fetch();

if (!$user_actual || $user_actual['rol'] !== 'admin') {
    session_destroy();
    header("Location: ../index.php");
    exit;
}

$mis_permisos = json_decode($user_actual['permisos'] ?? '[]', true);

function tienePermiso($permiso) {
    global $user_actual, $mis_permisos;
    if ($user_actual['id'] == 1) return true;
    if (is_array($mis_permisos) && in_array($permiso, $mis_permisos)) return true;
    return false;
}

$pagina_actual = basename($_SERVER['PHP_SELF']);

if (($pagina_actual == 'productos.php' || $pagina_actual == 'categorias.php' || $pagina_actual == 'artistas.php') && !tienePermiso('productos')) {
    header("Location: index.php"); exit;
}
if (($pagina_actual == 'ordenes.php' || $pagina_actual == 'cupones.php') && !tienePermiso('ventas')) {
    header("Location: index.php"); exit;
}
if (($pagina_actual == 'usuarios.php') && !tienePermiso('usuarios')) {
    header("Location: index.php"); exit;
}
if (($pagina_actual == 'backup.php' || $pagina_actual == 'logs.php') && !tienePermiso('config')) {
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | FanStash</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="../img/Logo.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f4f4f4; 
            overflow-x: hidden; 
            font-family: 'Inter', sans-serif;
        }
        
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            transition: all 0.3s;
        }

        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #000;
            color: #fff;
            min-height: 100vh;
            border-right: 1px solid #333;
            transition: all 0.3s;
            z-index: 999;
        }

        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px;
                position: fixed;
                height: 100%;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #overlay {
                display: none;
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.7);
                z-index: 998;
                cursor: pointer;
            }
            #overlay.active {
                display: block;
            }
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #000;
            border-bottom: 1px solid #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #sidebar ul.components { padding: 20px 0; }

        #sidebar ul li a {
            padding: 12px 25px;
            font-size: 0.9rem;
            display: block;
            color: #888;
            text-decoration: none;
            transition: 0.2s;
            text-transform: uppercase;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 1px;
            border-left: 4px solid transparent;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: #111;
            border-left: 4px solid #fff;
        }

        #sidebar ul li a.active {
            color: #fff;
            background: #111;
            border-left: 4px solid #fff;
            font-weight: bold;
        }

        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        #sidebarCollapse {
            display: none;
        }
        @media (max-width: 768px) {
            #sidebarCollapse {
                display: block;
                margin-bottom: 20px;
            }
            #content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div id="wrapper">
    
    <div id="overlay"></div>

    <nav id="sidebar">
        <div class="sidebar-header">
            <div>
                <h3 class="mb-0 text-white" style="font-family: 'Oswald';">FANSTASH</h3>
                <small class="text-secondary" style="font-family: 'Inter'; font-size: 0.6rem; letter-spacing: 2px;">
                    <?= htmlspecialchars(strtoupper($user_actual['nombre'])) ?>
                </small>
            </div>
            <button type="button" id="dismiss" class="btn btn-link text-white d-md-none">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <ul class="list-unstyled components">
            <li class="mb-1">
                <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="bi bi-grid-fill me-2"></i> Dashboard
                </a>
            </li>

            <?php if(tienePermiso('ventas')): ?>
            <li class="mb-1">
                <a href="ordenes.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'ordenes.php' ? 'active' : ''; ?>">
                    <i class="bi bi-receipt-cutoff me-2"></i> Pedidos
                </a>
            </li>
            <?php endif; ?>
            
            <?php if(tienePermiso('productos')): ?>
            <li class="text-muted small px-3 mt-3 mb-1 text-uppercase fw-bold" style="font-size: 0.7rem;">Inventario</li>
            
            <li>
                <a href="productos.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'productos.php' ? 'active' : ''; ?>">
                    <i class="bi bi-box-seam-fill me-2"></i> Productos
                </a>
            </li>
            <li>
                <a href="categorias.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categorias.php' ? 'active' : ''; ?>">
                    <i class="bi bi-tags-fill me-2"></i> Categorías
                </a>
            </li>
            <li>
                <a href="artistas.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'artistas.php' ? 'active' : ''; ?>">
                    <i class="bi bi-mic-fill me-2"></i> Artistas
                </a>
            </li>
            <?php endif; ?>

            <?php if(tienePermiso('ventas')): ?>
            <li>
                <a href="cupones.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cupones.php' ? 'active' : ''; ?>">
                    <i class="bi bi-ticket-perforated-fill me-2"></i> Cupones
                </a>
            </li>
            <?php endif; ?>

            <li class="text-muted small px-3 mt-3 mb-1 text-uppercase fw-bold" style="font-size: 0.7rem;">Sistema</li>

            <?php if(tienePermiso('usuarios')): ?>
            <li>
                <a href="usuarios.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>">
                    <i class="bi bi-people-fill me-2"></i> Usuarios & Roles
                </a>
            </li>
            <?php endif; ?>
            
            <?php if(tienePermiso('ventas')): // Reportes suele ir con ventas ?>
            <li>
                <a href="reportes.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reportes.php' ? 'active' : ''; ?>">
                    <i class="bi bi-bar-chart-fill me-2"></i> Reportes
                </a>
            </li>
            <?php endif; ?>

            <?php if(tienePermiso('config')): ?>
            <li>
                <a href="logs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'logs.php' ? 'active' : ''; ?>">
                    <i class="bi bi-shield-lock-fill me-2"></i> Bitácora
                </a>
            </li>
            <li>
                <a href="backup.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'backup.php' ? 'active' : ''; ?>">
                    <i class="bi bi-database-down me-2"></i> Backups
                </a>
            </li>
            <?php endif; ?>
        </ul>

        <div class="px-3 mt-4 mb-5">
            <a href="../index.php" target="_blank" class="btn btn-outline-light w-100 rounded-0 mb-2 btn-sm">VER TIENDA</a>
            <a href="../logout.php" class="btn btn-danger w-100 rounded-0 btn-sm">SALIR</a>
        </div>
    </nav>

    <div id="content">
        
        <button type="button" id="sidebarCollapse" class="btn btn-dark rounded-0 d-md-none mb-3 shadow">
            <i class="bi bi-list fs-4"></i>
        </button>